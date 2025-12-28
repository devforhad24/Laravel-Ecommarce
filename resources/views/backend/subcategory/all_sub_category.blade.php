@extends('admin.admin_dashboard')

@section('content')

  <div class="page-content">

    <nav class="page-breadcrumb">
      <ol class="breadcrumb">
        <a href="{{ route('subcategories.create') }}" class="btn btn-inverse-info">Add Sub Category</a>
      </ol>
    </nav>

    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title">Sub Category All</h6>
            <div class="table-responsive">
              <table id="dataTableExample" class="table">
                <thead>
                  <tr>
                    <th>Sl</th>
                    <th>Category Name</th>
                    <th>SubCategory Name</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($subcategories as $key => $item)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td>{{ $item->category->name }}</td>
                      <td>{{ $item->name }}</td>
                      <td>{{ $item->status ? 'Active' : 'Inactive' }}</td>
                      <td>{{ $item->description }}</td>
                      <td>
                        <form action="{{ route('subcategories.destroy', $item->id) }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <a href="{{ route('subcategories.edit', $item->id) }}" class="btn btn-inverse-warning">Edit</a>
                          <button type="submit" class="btn btn-inverse-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

@endsection