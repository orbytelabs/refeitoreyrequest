<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.products.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->except('_token');
        $input['product_price'] = $this->sanetizePrice($input['product_price']);
        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('images/products');
            $image->move($destinationPath, $filename);

            // Salva o caminho relativo no banco
            $input['product_image'] = 'images/products/' . $filename;
        }

        Product::create($input);

        return true;
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Types  $products
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        $product = Product::all();

        $table = [

            "draw" => $request->input('draw'),
            "recordsTotal" => count($product),
            "recordsFiltered" => count($product),
            'data' => $product,

        ];

        return $table;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        return $product;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Types  $products
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $input = $request->except('_token');
        $input['product_price'] = $this->sanetizePrice($input['product_price']);
        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('images/products');
            $image->move($destinationPath, $filename);

            // Salva o caminho relativo no banco
            $input['product_image'] = 'images/products/' . $filename;
        }

        $product->update($input);

        return true;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Types  $products
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {

        try {
            $product->delete();
        } catch (Exception $e) {
            return false;
        }
    }

    public function status(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    private function sanetizePrice($price)
    {
        // Remove pontos de milhar
        $price = str_replace('.', '', $price);

        // Troca vírgula decimal por ponto
        $price = str_replace(',', '.', $price);

        // Tira o simbolo de moeda, se houver
        $price = preg_replace('/[^\d.,]/', '', $price);

        // Converte para float
        return floatval($price);
    }
}
