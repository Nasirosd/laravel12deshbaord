@extends('backend.layouts.app')

@section('main')
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h1 class="mb-0 fs-3">Product Entry</h1>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
 <div class="col-lg-6">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New Product &amp; Entry</div>
                  </div>
                  <div class="card-body">
                    <form method="post" action="{{route('products.store')}}">
                      @csrf
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Name</label>
                        <input name="name" type="text" class="form-control" id="defaultEmail" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Details</label>
                        <textarea  name="details" rows="6" class="form-control" required></textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Quantity</label>
                        <input name="quantity" type="number" class="form-control" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Price</label>
                        <input name="price" type="number" class="form-control" required />
                      </div>
                      <button class="btn btn-success" type="submit">
                        Submit
                      </button>
                    </form>

                    


                  </div>
                </div>
              </div>
      </div>
    </div>
  </main>
@endsection
