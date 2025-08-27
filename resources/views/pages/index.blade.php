@extends('app/layout')

@section('content')
    <pre></pre>
    <form id="withdrawForm">
        @csrf
        <h1>Withdraw</h1>
        <div class="mb-3">
            <label class="form-label">Enter your bill</label>
            <input type="text" name="amount" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    <div class="" id="result"></div>
@endsection