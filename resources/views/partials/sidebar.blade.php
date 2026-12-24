 <div class="col-md-2 sidebar">

            <h5 class="text-white mb-4">MENU</h5>

            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('products.create') }}" class="{{ request()->routeIs('products.create') ? 'active' : '' }}">
                Add Product
            </a>

          </div>