@extends('admin/layouts.master') @section('content') 
  <div class="row">
            <div class="col-12">
              <div class="card global-shadow p-3 w-100">
                <div class="d-block d-sm-flex align-items-center justify-content-between">
                  <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown">
                    <span>
                      <img src="{{asset('resources//images/files.svg')}}" alt="">
                    </span>
                    <span class="mt-1 ms-2">Terms and Conditions</span>
                  </p>
                  <button class="btn btnRed px-4 py-2 fw-500 border-0"> Save</button>
                </div>
              </div>
            </div>
          </div>
          <div class="row pt-4">
            <div class="col-lg-12 position-relative">
              <div class="border-0">
                <div class="card global-shadow p-4 w-100">
                  <textarea id="editor"></textarea>
                </div>
              </div>
            </div>
          </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
    <script>
      ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
          console.error(error);
        });
    </script>
@endsection