<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">


</head>

  <style>

    .LogoImg{
width:50px;
    }
nav{
box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
padding: 0;
margin:0;
}
body{
  background-color: 	/*#eae2f0; */ #e5e7f8;
 /* background-color: 	#fbeeff; */

}


.nav-link {
  font-weight:bold;
  color: rgb(65, 57, 57) !important;
/*  color: rgb(247, 241, 241) !important;*/
}

.nav-link:hover{
  font-weight:bold; color: blueviolet !important;
}

.MenuBar{
/*  background: rgb(45,0,247);
background: linear-gradient(45deg, rgba(161,0,242,1) 33%, rgba(219,0,182,1) 100%);*/
  position: absolute;
  width: 20vw;
  top: 6vw;
padding: 0;
margin:0;
background-color: white;
height: 100% !important;
z-index: 2;
box-shadow: 19px 15px 30px -6px rgba(0,0,0,0.1);
border-radius: 5px;
display: none;
}
.ListMenu{

  position: relative;
height: 100vw;
}
.nav-item-Vert{
  border-bottom:1px solid rgba(0, 0, 0, 0.24);
  margin-left:5px;

}

.dropdown-item{
font-weight: bold!important ;
}
.dropdown-item:hover{


  font-weight:bold; color: blueviolet !important;
}
  </style>
  <body>



    <div class="nav flex-column nav-underline MenuBar"  id="SideMenuBar">

   <!--   <div class="list-group ListMenu" >
        <a href="#" class="list-group-item list-group-item-action " aria-current="true">
          Sites
        </a>
        <a href="#" class="list-group-item list-group-item-action">Add Site</a>
        <a href="#" class="list-group-item list-group-item-action">Logout</a>
        </div>
      -->



              <li class="nav-item nav-item-Vert" style="">
          <a class="nav-link" aria-current="page" href="/Sitelist">SiteList</a>
        </li>


              <li class="nav-item nav-item-Vert" style="">
          <a class="nav-link" aria-current="page" href="/Upload-Files">Upload Files</a>
        </li>


              <li class="nav-item nav-item-Vert" style="">
          <a class="nav-link" aria-current="page" href="/Checklist">Checklist</a>
        </li>









    <!--
        <li class="nav-item nav-item-Vert">
          <a class="nav-link" aria-current="page" href="/">Add Site</a>
        </li>
 -->
<!--

        <li class="nav-item nav-item-Vert">
          <a class="nav-link" aria-current="page" href="/Edit-or-AddNode">upgrade Request List</a>
        </li>
      -->











        <li class="nav-item nav-item-Vert">
          <a class="nav-link" aria-current="page" href="/Logout">Logout</a>
        </li>

    </div>




    <nav class="navbar navbar-expand-lg bg-body-tertiary "  >
      <div class="container-fluid ">
        <a class="navbar-brand" href="#" onclick="OpenSideMenu();">

          <svg  width="30" height="30" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
          </svg>
        </a>
          <a class="navbar-brand" href="/Home">

          <img src="{{ URL::to('/') }}/We_logo.png" class="LogoImg" alt="">
        </a>

      <!--  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">

   <li class="nav-item">
              <a class="nav-link" href="/Task-view-Search">Sites</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/Task-view-Search">Add Site</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/Task-view-Search">Add Site</a>
            </li>




        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            User Data
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/Search-User-Add-User-Data">Add User Data</a></li>
            <li><a class="dropdown-item" href="/Search-User-For-View-User-Data">Search User Data</a></li>
          </ul>
        </li>



        <li class="nav-item">
          <a class="nav-link" href="/LogOut">Logout</a>
        </li>

          </ul>

        </div> -->
      </div>
    </nav>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>


<script>
 const SideMenuBar =  document.getElementById('SideMenuBar');

 function OpenSideMenu(){



  if(SideMenuBar.style.display == "block"){
    SideMenuBar.style.display="none";

  }else{
    SideMenuBar.style.display="block";


  }



 }


  </script>
  </body>

</html>
