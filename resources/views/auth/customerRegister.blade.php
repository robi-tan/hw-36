@extends('layouts.frontendlayout')
@section('main')
<div class="col-lg-5 mx-auto my-5">
    <div class="card">
        <div class="card-body my-3">
            <form action="{{route('customer.register.confirm')}}" method="POST">
                @csrf
                <input type="text" name="name" class="form-control mb-3" placeholder="username">
                <input type="email" name="email" class="form-control mb-3" placeholder="Email">
                <input type="password" name="password" class="form-control mb-3" placeholder="Password">
                <button type="submit" style="width: 100%; border-radius:5px; justify-content:center;" class="btn btn-primary">Register</button>
                <div class="row align-items-center">
                    <a href="#" class="col-lg-6"><img src="https://programtom.com/dev/wp-content/uploads/2023/12/1_u0bwdudgoyKjSLntsRcqiw.png" class=" img-fluid" alt=""></a>
                    <a href="#" class="col-lg-6"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQCCw_mwj8ByjKe-BCChXyWjZenO689HzzKqA&s" class=" img-fluid" alt=""></a>
              </div>
              <hr>
                <div class="text-center"><a href="{{ route('customer.login')}}" class="text-dark">Sign-In</a></div>
            </form>
        </div>
    </div>
</div>
@endsection