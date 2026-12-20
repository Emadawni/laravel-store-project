<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = session()->get('cart', []);

        $newQty = isset($cart[$product->id]) ? $cart[$product->id]['qty'] + $qty : $qty;

        if ($newQty > $product->quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة في المخزون');
        }

        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $newQty,
            'image' => $product->image,
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'تمت إضافة المنتج إلى السلة');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back();
        }

        $qty = (int) $request->input('qty', 1);

        if ($qty <= 0) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return back()->with('success', 'تم حذف المنتج من السلة');
        }

        $product = Product::find($id);
        if (!$product || $qty > $product->quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة في المخزون');
        }

        $cart[$id]['qty'] = $qty;
        session()->put('cart', $cart);

        return back()->with('success', 'تم تحديث الكمية');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back()->with('success', 'تم حذف المنتج من السلة');
    }

    public function showCheckout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة حالياً');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('cart.checkout', compact('cart', 'total'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:191',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة حالياً');
        }

        $itemsData = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            if (!$product) {
                return back()->with('error', 'أحد المنتجات لم يعد متوفراً');
            }

            if ($product->quantity < $item['qty']) {
                return back()->with('error', 'الكمية غير كافية للمنتج: ' . $product->name);
            }

            $total += $product->price * $item['qty'];
            $itemsData[] = [
                'product' => $product,
                'qty' => $item['qty'],
                'price' => $product->price,
            ];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($itemsData as $row) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $row['product']->id,
                'price' => $row['price'],
                'qty' => $row['qty'],
            ]);

            $row['product']->decrement('quantity', $row['qty']);
        }

        session()->forget('cart');

        $redirectRoute = Auth::check() ? 'orders.my' : 'home';

        return redirect()->route($redirectRoute)->with('success', 'تم تأكيد طلبك بنجاح، رقم الطلب: #' . $order->id);
    }
}