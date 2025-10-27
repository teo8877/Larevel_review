<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Danh sách Sản phẩm</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                </tr>
            </thead>
            {{--<tbody>
                 Dữ liệu sản phẩm sẽ được lặp ở đây sau
                <tr>
                    <td>1</td>
                    <td>Sản phẩm mẫu 1</td>
                    <td>100,000đ</td>
                </tr>
                 <tr>
                    <td>2</td>
                    <td>Sản phẩm mẫu 2</td>
                    <td>250,000đ</td>
                </tr>
            </tbody>--}}

            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price, 0, ',', '.') }}đ</td>
                    </tr>
                @endforeach
            </tbody>

            </tbody>
        </table>
    </div>
</body>
</html>
