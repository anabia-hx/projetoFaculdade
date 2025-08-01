<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\ItemOrder;
use App\Models\Card;
use App\Models\Operation;
use App\Models\SettingsShippingCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

         $quantity *= 2;
        

        if ($product->stock < $quantity) {
            return redirect()->route('cart.index')->withErrors("Quantidade de {$product->name} disponível: {$product->stock}.");
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'discount' => $product->discount ?? 0,
            ];
        }

        $cart[$product->id]['subtotal'] = ($cart[$product->id]['price'] - $cart[$product->id]['discount']) * $cart[$product->id]['quantity'];

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        $newQuantity = $request->quantity;

        $product = Product::find($productId);
        if (!$product) {
            return back()->withErrors(['Produto não encontrado.']);
        }

        if ($product->stock < $newQuantity) {
            return back()->withErrors(['Estoque insuficiente para "' . $product->name . '". Disponível: ' . $product->stock . '.']);
        }

        if (!isset($cart[$productId])) {
            return back()->withErrors(['Este produto não está no seu carrinho.']);
        }

        if ($newQuantity == 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId]['quantity'] = $newQuantity;
            $cart[$productId]['subtotal'] = ($cart[$productId]['price'] - $cart[$productId]['discount']) * $newQuantity;
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Quantidade atualizada com sucesso.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produto removido do carrinho.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Carrinho limpo.');
    }

    public function showConfirmationForm()
    {
        $user = Auth::user();
        $cart = session('cart', []);

        if (!$user || $user->type !== 'member') {
            return redirect()->route('login')->withErrors('Apenas membros podem comprar.');
        }

        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors('O carrinho está vazio.');
        }

        return view('cart.confirm', compact('user', 'cart'));
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->type !== 'member') {
            return redirect()->route('login')->with('error', 'Apenas membros podem comprar.');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'O carrinho está vazio.');
        }

        $subtotal = 0;
        $outOfStock = [];

        foreach ($cart as $productId => $item) {
            $unit = $item['price'] - $item['discount'];
            $subtotal += $unit * $item['quantity'];

            $product = Product::find($productId);
            if ($product->stock < $item['quantity']) {
                $outOfStock[] = $product->name;
            }
        }

        $shipping = SettingsShippingCost::where('min_value_threshold', '<=', $subtotal)
            ->where('max_value_threshold', '>', $subtotal)
            ->value('shipping_cost') ?? 0;

        $total = $subtotal + $shipping;

        $card = $user->card;
        if ($card->balance < $total) {
            return redirect()->route('cart.index')->with('error', 'Saldo insuficiente no cartão.');
        }

        $request->validate([
            'nif' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:255',
        ]);

        $order = Order::create([
            'member_id' => $user->id,
            'status' => 'pending',
            'date' => Carbon::now(),
            'total_items' => count($cart),
            'total' => $total,
            'shipping_cost' => $shipping,
            'delivery_address' => $request->input('delivery_address'),
            'nif' => $request->input('nif'),
        ]);

        foreach ($cart as $productId => $item) {
            ItemOrder::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'discount' => $item['discount'],
                'subtotal' => ($item['price'] - $item['discount']) * $item['quantity'],
            ]);

            Product::find($productId)->decrement('stock', $item['quantity']);
        }

        $card->decrement('balance', $total);

        Operation::create([
            'card_id' => $card->id,
            'type' => 'debit',
            'value' => $total,
            'date' => now()->toDateString(),
            'debit_type' => 'order',
            'order_id' => $order->id,
        ]);

        session()->forget('cart');

        $message = 'Compra concluída com sucesso!';
        if (count($outOfStock)) {
            $message .= ' ⚠️ Aviso: entrega atrasada para: ' . implode(', ', $outOfStock);
        }

        return redirect()->route('cart.index')->with('success', $message);
    }
}
