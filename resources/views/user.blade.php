@extends('layout.main')
@section('content')
<div class="col-md-6">
  <div class="card mb-4">
    <div class="card-header">
      <h3 class="card-title">Simple Full Width Table</h3>

      <div class="card-tools">
        <ul class="pagination pagination-sm float-end">
          <li class="page-item">
            <a class="page-link" href="#">&laquo;</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="#">1</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="#">2</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="#">3</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="#">&raquo;</a>
          </li>
        </ul>
      </div>
    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 10px">No</th>
            <th>nama</th>
            <th>email</th>
            <th style="width: 40px">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($data as $d)
          <tr class="align-middle">

            <td>{{$loop->iteration}}</td>
            <td>{{$d->name}}</td>
            <td>
              {{$d->email}}
            </td>
            <td>
              <div class="d-flex justify-content-center gap-2">
                <a href="" class="btn btn-sm btn-primary">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>

                <a href="" class="btn btn-sm btn-danger">
                  <i class="bi bi-trash"></i> Delete
                </a>
              </div>
            </td>
          </tr>
          @endforeach

        </tbody>
      </table>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->

  <div class="card mb-4">
    <div class="card-header">
      <h3 class="card-title">Striped Full Width Table</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
      <table class="table table-striped">
        <thead>
          <tr>
            <th style="width: 10px">#</th>
            <th>Task</th>
            <th>Progress</th>
            <th style="width: 40px">Label</th>
          </tr>
        </thead>
        <tbody>
          <tr class="align-middle">
            <td>1.</td>
            <td>Update software</td>
            <td>
              <div class="progress progress-xs">
                <div
                  class="progress-bar progress-bar-danger"
                  style="width: 55%"></div>
              </div>
            </td>
            <td><span class="badge text-bg-danger">55%</span></td>
          </tr>
          <tr class="align-middle">
            <td>2.</td>
            <td>Clean database</td>
            <td>
              <div class="progress progress-xs">
                <div class="progress-bar text-bg-warning" style="width: 70%"></div>
              </div>
            </td>
            <td>
              <span class="badge text-bg-warning">70%</span>
            </td>
          </tr>
          <tr class="align-middle">
            <td>3.</td>
            <td>Cron job running</td>
            <td>
              <div class="progress progress-xs progress-striped active">
                <div class="progress-bar text-bg-primary" style="width: 30%"></div>
              </div>
            </td>
            <td>
              <span class="badge text-bg-primary">30%</span>
            </td>
          </tr>
          <tr class="align-middle">
            <td>4.</td>
            <td>Fix and squish bugs</td>
            <td>
              <div class="progress progress-xs progress-striped active">
                <div class="progress-bar text-bg-success" style="width: 90%"></div>
              </div>
            </td>
            <td>
              <span class="badge text-bg-success">90%</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
@endsection