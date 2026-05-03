<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container mt-5 mb-5">
        <a href="{{route('products.index')}} " class="btn btn-md btn-secondary mb-3">Back</a>
        <div class="row">
            <div class="col-mt4">
                <div class="card border-0 shadow-sm rounded">
                    <img src="{{ asset('/storage/products/'.$product->image) }}"
                    class="rounded" style="width: 150px">
                </div>
            </div>
        </div>
        <div class="com-md-8">
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">
                    <h3>{{ $product->title }}</h3>
                    <hr>
                    <p>{{"Rp".number_format($product->price, 0, ',', '.')}}</p>
                    <code>
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </code>
                    <br>
                    <p>Stock: {{ $product->stock }}</p>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>      
</body>
</html>