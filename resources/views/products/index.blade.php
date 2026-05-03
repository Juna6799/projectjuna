<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head> 
<body >
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>
                    <h3 class="text-center my-4">List Products</h3>
                    <hr>
                </div>
                <div class="card border=0 shadow-sm rounded">
                    <div class="car-body">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-md btn-success mb-3">BACK TO DASHBOARD</a>
                        <a href="{{ route('products.create') }}" class="btn btn-md btn-success mb-3">ADD PRODUCT</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">IMAGE</th>
                                    <th scope="col">TITLE</th>
                                    <th scope="col">PRICE</th>
                                    <th scope="col">STOCK</th>
                                    <th scope="col" style="width: 20%">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                <tr>
                                    <td class="text-center">
                                        <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded product-thumb">
                                    </td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{"Rp".number_format($product->price,2,',','.')}}</td>
                                    <td>{{ $product->stock }}</td>

                                    <td class="text-center">
                                        <form action="{{route('products.destroy', $product ->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah ente yakin cuk?');">
                                           <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-primary">SHOW</a>
                                           <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-danger">UPDATE</a>
                                           @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">DELETE</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <div class="alert alert-danger">
                                    Data Product TIDAK TERSEDIA!
                                </div>
                                @endforelse    
                            </tbody>
                        </table>
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>