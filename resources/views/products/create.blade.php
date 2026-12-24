 @extends('layouts.app')
@section('content')
            <div class="main-content">

                <h3 class="mb-4">Add Product</h3>

                <div class="card p-4">

                    <form>

                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" placeholder="Enter product name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Price</label>
                            <input type="number" class="form-control" placeholder="Enter product price">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select">
                                <option>Select Category</option>
                                <option>Electronics</option>
                                <option>Clothing</option>
                                <option>Accessories</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="4" placeholder="Enter product description"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control">
                        </div>

                        <button type="button" class="btn btn-primary">
                            Add Product
                        </button>

                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>

                    </form>

                </div>

            </div>

 
@endsection