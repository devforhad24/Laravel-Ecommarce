@extends('admin.admin_dashboard')

@section('content')

  <div class="page-content">

    <nav class="page-breadcrumb">
      <ol class="breadcrumb">
        <a href="{{ route('add.category') }}" class="btn btn-inverse-info">Add Category</a>
      </ol>
    </nav>

    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title">Categories</h6>
            <div class="table-responsive">
              <table id="dataTableExample" class="table">
                <thead>
                  <tr>
                    <th>Sl</th>
                    <th>Category Name</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($categories as $key => $item)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td>{{ $item->name }}</td>
                      <td>{{ $item->status ? 'Active' : 'Inactive' }}</td>
                      <td>{{ $item->description }}</td>
                      <td>
                        <a href="{{ route('edit.category', $item->id) }}" class="btn btn-inverse-warning">Edit</a>
                        <a href="{{ route('delete.category', $item->id) }}" class="btn btn-inverse-danger" id="delete">Delete</a>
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