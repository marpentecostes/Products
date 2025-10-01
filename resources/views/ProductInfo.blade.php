@extends('layout')

@section('title', 'Product Information')

@section('content')
  <h1 class="text-center mb-4">Product Information</h1>


  <!-- Product Input Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form class="row g-3" action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="col-md-6">
          <label class="form-label">Product ID</label>
          <input type="text" name="product_id" class="form-control" placeholder="Enter Product ID">
        </div>
        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="product_name" class="form-control" placeholder="Enter Product Name">
        </div>
        <div class="col-md-6">
          <label class="form-label">Product Category</label>
          <input type="text" name="product_category" class="form-control" placeholder="Enter Category">
        </div>
        <div class="col-md-3">
          <label class="form-label">Product Quantity</label>
          <input type="number" name="product_quantity" class="form-control" placeholder="Enter Quantity">
        </div>
        <div class="col-md-3">
          <label class="form-label">Product Price</label>
          <input type="number" step="0.01" name="product_price" class="form-control" placeholder="Enter Price">
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary me-2">Add Product</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Table for Product List Information -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0">Product List</h5>
        <!-- Search Bar -->
        <form class="d-flex" role="search" action="{{ route('products.search') }}" method="GET">
          <input class="form-control me-2" type="search" name="search" placeholder="Search product name..." aria-label="Search">
          <button class="btn btn-outline-primary" type="submit">Search</button>
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>Product ID</th>
              <th>Name</th>
              <th>Category</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $product)
            <tr>
              <td>{{ $product['id'] }}</td>
              <td>{{ $product['name'] }}</td>
              <td>{{ $product['category'] }}</td>
              <td>{{ $product['quantity'] }}</td>
              <td>{{ $product['price'] }}</td>
              <td>
                <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                <form action="{{ route('products.destroy', $product['id']) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection