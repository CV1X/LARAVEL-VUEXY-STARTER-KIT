@extends('layouts/blankLayout')

@section('title', 'Neautorizat - 403')

@section('page-style')
  <!-- Page -->
  <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-misc.css')}}">
  <style>
    html, body {
      overflow-y: hidden;
    }
  </style>
@endsection

@section('content')
<div class="container-xxl container-p-y">
  <div class="misc-wrapper">
    <h1 class="mb-2 mx-2" style="line-height: 6rem;font-size: 6rem;">403</h1>
    <h4 class="mb-2 mx-2">Nu sunteți autorizat! 🔐</h4>
    <p class="mb-6 mx-2">Nu aveți permisiunea de a accesa această pagină. Mergeți la pagina principală!</p>
    <a href="{{url('/')}}" class="btn btn-primary waves-effect waves-light">Înapoi la pagina principală</a>
    <div class="mt-4">
      <img src="{{ asset('assets/img/illustrations/page-misc-under-maintenance.png') }}" alt="page-misc-not-authorized" width="550" class="img-fluid">
    </div>
  </div>
</div>
@endsection
