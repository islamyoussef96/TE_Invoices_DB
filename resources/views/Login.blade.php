<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <title>Login</title>

</head>
<style>
    .Login{
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        position: absolute;
        top:20vh;
        left: 25vw;
        height: 60vh;
        background-color: rgb(215, 228, 228);
    }
    .We_logo{
        position:absolute;
        top: 1%;
        width: 19%;
        left: 40%;

    }
    .Login_input{
        position: absolute;

        top: 57%;
        left: 30%;
    }
    .Login_input input{
        width: 120%;

    }
    .submit_btn  {
    color: aliceblue; left: 9%; background-color: rgb(91, 44, 145);}
    .submit_btn:hover{
        border: 1px solid;
        color: #7209b7;
    }
</style>
<body>
<div class="container-fluid" style="position:fixed;width: 100vw; height: 50vh;  background-color:#7209b7;">   </div>
    <div class="container-fluid text-center"style=" position:absolute; color: aliceblue;">
        <div class="row">
          <div class="col" >

          </div>
          <div class="col-6 Login">
            <img src="We_logo.png" class="img-fluid We_logo">
            <h4 style="position: absolute; font-size: 3vw; top: 20vh;left:21vw  ;color:black;">Login</h4>
            <div class="input-group mb-3 Login_input">
             <form action="/Login" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" class="form-control" placeholder="User ID" >
                <br>
                <input type="password" class="form-control" placeholder="Password" >
                <br>
                <button name="Login" class="btn submit_btn" style="">Login</button>
            </div>
            </form>

        </div>
          <div class="col">

          </div>
        </div>
        </div>


</body>
</html>
