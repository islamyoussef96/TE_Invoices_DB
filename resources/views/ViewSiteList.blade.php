<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SiteList</title>
</head>
<style >    .table th{

    background-color: blueviolet !important;
}

.btn-primary{
        background-color: blueviolet !important;
    }
    .btn-primary:hover{
       background-color: rgb(72, 25, 115) !important;

    }
    input:read-only {
        background-color: lightgray;
    }

    .AccordionBTN{
    /*    background-color: blueviolet !important; */
     background-color: rgb(106, 31, 176) !important;
color: aliceblue !important;
font-weight: bold;
    }

        .btn-AccordionBTN:hover{
       background-color: rgb(72, 25, 115) !important;




    }


     .accordion{
       background-color: inherit;
     }

     .accordion-button{
border-radius: 10px !important;
margin-bottom: 5px;
     }
.AccordionBTN:hover{

     }
 td{
      color: rgb(113, 104, 104) !important;
      font-weight: 800;
      font-size: 18px;
      border-bottom-color:rgb(72, 25, 115) !important;


}
tr{
    border-radius: 10px !important;
}


.accordion-button:not(.collapsed)::after {
  background-image: url("/icons8arrow.png") !important;
 transform: rotate(-90deg);
}

.accordion-button::after {
  background-image: url("/icons8arrow.png") !important;

}



    </style>


<body>

<x-header></x-header>


<br><br>
<div class="container text-center" style="position: relative; top:5wv;">
  <div class="row">
    <div class="col-2">
    </div>
    <div class="col">
<div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><svg  x="0px" y="0px" width="40" height="40" viewBox="0 0 50 50">
                <path d="M 21 4 C 11.082241 4 3 12.082241 3 22 C 3 31.917759 11.082241 40 21 40 C 24.62177 40 27.99231 38.91393 30.820312 37.0625 L 43.378906 49.621094 L 47.621094 45.378906 L 35.224609 32.982422 C 37.581469 29.938384 39 26.13473 39 22 C 39 12.082241 30.917759 4 21 4 z M 21 8 C 28.756241 8 35 14.243759 35 22 C 35 29.756241 28.756241 36 21 36 C 13.243759 36 7 29.756241 7 22 C 7 14.243759 13.243759 8 21 8 z"></path>
                </svg></span>
  <input type="text" class="form-control" placeholder="Site ID" aria-label="Username" aria-describedby="basic-addon1">
</div>

    </div>
    <div class="col-2">

    </div>
  </div>


  <div class="row">
<div class="col"></div>
<div class="col"></div>
<div class="col">
<input type="submit" value="Search" class="btn btn-primary">
</div>
<div class="col"></div>
<div class="col"></div>

  </div>

  <br>
  <br>

  <div class="accordion accordion-flush" id="accordionFlushExample">

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class=" accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
        Civil
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">

        <table class="table">

  <tbody>
    <tr>
      <td style="font-weight: bold">PAC</td>
      <td>
        <a href="#" class="btn btn-primary tablebtn">view</a>
      </td>
      <td>
            <a href="#" class="btn btn-primary tablebtn">Download</a>

      </td>
    </tr>
    <tr>
              <td style="font-weight: bold">Invoice</td>
      <td>
           <a href="#" class="btn btn-primary tablebtn">view</a>

      </td>
      <td>
           <a href="#" class="btn btn-primary tablebtn">Download</a>


      </td>
    </tr>

  </tbody>
</table>



    </div>

  </div>
  </div>


  <!------------------------------------------------------------------------------------------------------------------------------->
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
      RAN
      </button>
    </h2>
    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the second item’s accordion body. Let’s imagine this being filled with some actual content.</div>
    </div>
  </div>


  <!------------------------------------------------------------------------------------------------------------------------------->


  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
       Microwave
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>

  <!------------------------------------------------------------------------------------------------------------------------------->

    <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
       Fiber
      </button>
    </h2>
    <div id="flush-collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>


  <!------------------------------------------------------------------------------------------------------------------------------->


    <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
       Power
      </button>
    </h2>
    <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>




  <!------------------------------------------------------------------------------------------------------------------------------->


    <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
       Upgrade
      </button>
    </h2>
    <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>
  <!------------------------------------------------------------------------------------------------------------------------------->


    <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed AccordionBTN" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
       Dismantle
      </button>
    </h2>
    <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>


</div>

<br>
<br>
</div>


</body>
</html>
