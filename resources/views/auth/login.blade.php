<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container">
        <form action="{{ route('login-user') }}" method="post" style="width: 50%;border:3px solid black; 2%;padding:2%;">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Email" name="email" value="">
                <span  class="text-danger">
                    @error('email'){{ $message }}  @enderror </span>
            </div>
            <div class="form-group">
                  <label>Password</label>
                <input type="password" class="form-control" placeholder="Password" name="password" value="">
                <span  class="text-danger">
                    @error('password'){{ $message }} @enderror </span>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        
        </form>
    </div>
</body>
</html>