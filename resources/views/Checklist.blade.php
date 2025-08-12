<!DOCTYPE html>
<html>
        <head>
    <meta charset="UFT-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
        </head>
<!----------------------------------------------------------------------------------------------------------------------------->


        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>

<!----------------------------------------------------------------------------------------------------------------------------->
<style>



.table-striped td ,th{
    border-bottom:1px solid gray;
font-size:auto;width:100%;
  }
    #header_1{
        position: relative;
    }
.btn{
background-color:darkmagenta; width:auto;height:auto;font-size:10px;position:relative;font-weight:700;left:900px;bottom:10px; border-radius:3px;}

.btn:hover{color:#660066;background-color:white;}

  .navbar{
        background: rgb(2,0,36);
        background: linear-gradient(347deg, rgba(2,0,36,1) 0%, rgba(73,0,102,1) 21%, darkmagenta 52%);
        border-radius:10px;
      position:;font-size: 2vw;
      display:flex;
      align-content: space-between;
text-align: left;      font-family:;
      width:12vw;
      /*background-color: #660066;#333399)   rgba(94,0,102,1)*/
      height: 50vw;
  }

  .navbar a{
      display:flex;
      flex-flow:column wrap;
	  align-content:;
      padding:0vw;
      color:#fff;
      margin:0;
      margin-bottom:5vw;
      font-weight: 600;


  }

  .nav{
  flex-flow:column;
  }
   .navbar a:hover{
      color:#b817d7;
  }
    .list-group{
         border: none; background-color: inherit;position: absolute; width: 35vw;top: 15vw; left: 60vw;
    }
    .img-fluid{
        width: 100%;height: 100%;
    }
	.table-striped{
	display:none;
	width:100%;
	}

	.table-striped>tbody>tr:nth-child(odd)>td,
.table-striped>tbody>tr:nth-child(odd)>th {
   background-color: darkmagenta;
   width:100%;
   color:aliceblue;
   font-weight:700;
 }


   input{
 margin-right:5px;
 }

 .btn{
 color:aliceblue;

 }

 .nav-link.active{
color:#b817d7;

}

/****************************************************************************************************************************/

  @media only screen and (max-width: 778px){
 .table-striped td ,th{
    border-bottom:1px solid gray;
font-size:16px;
  }
    #header_1{
        position: relative;
    }
.btn{
background-color:darkmagenta; width:auto;height:auto;font-size:10px;position:relative;font-weight:700;left:650px;bottom:10px; border-radius:3px;}

.btn:hover{color:#660066;background-color:white;}

  .navbar{
        background: rgb(2,0,36);
        background: linear-gradient(347deg, rgba(2,0,36,1) 0%, rgba(73,0,102,1) 21%, darkmagenta 52%);
        border-radius:10px;
      position:;font-size: 2vw;
      display:flex;
      align-content: space-between;
text-align: left;      font-family:;
      width:12vw;
      /*background-color: #660066;#333399)   rgba(94,0,102,1)*/
      height: 50vw;
  }

  .navbar a{
      display:flex;
      flex-flow:column wrap;
	  align-content:;
      padding:0vw;
      color:#fff;
      margin:0;
      margin-bottom:5vw;
      font-weight: 600;


  }

  .nav{
  flex-flow:column;
  }
   .navbar a:hover{
      color:#b817d7;
  }
    .list-group{
         border: none; background-color: inherit;position: absolute; width: 35vw;top: 15vw; left: 60vw;
    }
    .img-fluid{
        width: 100%;height: 100%;
    }
	.table-striped{
	display:none;

	}

	.table-striped>tbody>tr:nth-child(odd)>td,
.table-striped>tbody>tr:nth-child(odd)>th {
   background-color: darkmagenta;
   width:100%;
   color:aliceblue;
   font-weight:700;
   display:flex;

 }
   input{
 margin-right:5px;
 }

 .btn{
 color:aliceblue;

 }

 .nav-link.active{
color:#b817d7;

}
    }

	/**************************************************************************************************************************************/

    @media only screen and (max-width: 480px){
        .list-group{
            position: relative;
            top: 0;
            left: 0;
            width: auto;
        }
            .img-fluid{
        width: 100%;height: 50vw;
    }

	.btn{
background-color:darkmagenta; width:auto;height:auto;font-size:10px;position:relative;font-weight:700;left:380px;bottom:10px; border-radius:3px;}



	  .navbar{

  }
  	.table-striped>tbody>tr:nth-child(odd)>td,
.table-striped>tbody>tr:nth-child(odd)>th {
   background-color: darkmagenta;
   width:100%;
   color:aliceblue;
   font-weight:600;
   display:flex;
 }

  input{
 margin-right:5px;
 }

  .nav {
  	  display:flex;
	  flex-direction:row;
	  flex-wrap:wrap;
	  align-content:space-around;
  }
  .nav a{
  margin: 0 8vw;
  font-size:18px;
  }

	.container-fluid{
	flex-flow:column;
      padding:0vw;


	}
	.navbar{
    border-radius:5px;
	  display:flex;
	  flex-direction:row;
    justify-content: space-around ;
    align-items:center;
	      width:100vw;
      /*background-color: #660066;#333399)   rgba(94,0,102,1)*/
      height: 8vw;

	}
    }

	 @media only screen and (max-width: 380px){
        .list-group{
            position: relative;
            top: 0;
            left: 0;
            width: auto;
        }
            .img-fluid{
        width: 100%;height: 50vw;
    }




	.btn{
background-color:darkmagenta; width:auto;height:auto;font-size:10px;position:relative;font-weight:700;left:280px;bottom:10px; border-radius:3px;}


    	.table-striped>tbody>tr:nth-child(odd)>td,
.table-striped>tbody>tr:nth-child(odd)>th {
   background-color: darkmagenta;
   width:100%;
   color:aliceblue;
   font-weight:600;
   font-size:11px;
   display:flex;
 }
 input{
 margin-right:5px;
 }


  .nav {
  	  display:flex;
	  flex-direction:row;
	  flex-wrap:wrap;
	  align-content:space-around;
  }
  .nav a{
  margin: 0 9vw;
  font-size:14px;
  }

	.container-fluid{
	flex-flow:column;
      padding:0vw;


	}
	.navbar{
    border-radius:5px;
	  display:flex;
	  flex-direction:row;
    justify-content: space-around ;
    align-items:center;
	      width:100vw;
      /*background-color: #660066;#333399)   rgba(94,0,102,1)*/
      height: 8vw;

	}
    }



</style>

<script type="text/javascript">
function opentab(evt,tab_1) {
  var i, table_striped_1 , tablinks;
  table_striped_1 = document.getElementsByClassName("table");
  for (i = 0; i < table_striped_1.length; i++) {
    table_striped_1[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("nav-link");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");

  }
  document.getElementById(tab_1).style.display = "flex";
  document.getElementById(tab_1).style.width = "100%";
  evt.currentTarget.className += " active";
}



var eng_name = document.getElementById("ENGName");
var Date_11 = document.getElementById("Date_1");
var Site_ID_1 = document.getElementById("SiteID");
function convToPDF(){

const Data_1=[];
var eng_name = document.getElementById("ENGName");
var Date_11 = document.getElementById("Date_1");
var Site_ID_1 = document.getElementById("SiteID");

Data_1.push(eng_name.value);
Data_1.push(Date_11.value);
Data_1.push(Site_ID_1.value);

var Outdoor_11 = document.getElementsByName("Outdoor_snags");
var Indoor_11 = document.getElementsByName("Indoor_snags");
var Power_11 = document.getElementsByName("Power_snags");
var MW_11 = document.getElementsByName("MW_snags");
Data_1.push("Outdoor : ");
for(let i=0 ;i < Outdoor_11.length;i++){

if(Outdoor_11[i].checked == 1){


Data_1.join('\n');
var out= Outdoor_11[i].value.toString();
Data_1.push(out);


Data_1.join('\n');

}

}Data_1.push("Indoor : ");
for(let i=0 ;i < Indoor_11.length;i++){

if(Indoor_11[i].checked == 1){


Data_1.join('\n');
var in_1= Indoor_11[i].value.toString();
Data_1.push(in_1);


Data_1.join('\n');

}

}
Data_1.push("Power : ");
for(let i=0 ;i < Power_11.length;i++){

if(Power_11[i].checked == 1){


Data_1.join('\n');
var Power_1= Power_11[i].value.toString();
Data_1.push(Power_1);


Data_1.join('\n');

}

}
Data_1.push("Microwave : ");
for(let i=0 ;i < MW_11.length;i++){

if(MW_11[i].checked == 1){


Data_1.join('\n');
var MW_1= MW_11[i].value.toString();
Data_1.push(MW_1);


Data_1.join('\n');

}

}
var doc = new jsPDF();
 doc.setFontSize(10);
doc.text(Data_1, 10, 10,{lineHeightFactor: 2});
doc.save(Site_ID_1.value + '.pdf');

Data_1.remove();
}

</script>
<body style="">

    <div class="container-fluid"style="margin: 0px;padding: 0px;" id="header_1">
               <img src="backgound.jpg" style=""class="img-fluid" >

      <div class="d-flex flex-column flex-wrap" style="position: absolute; color: aliceblue; top:0px; ">
    <h2 class="fw-bold p-2" style="font-size: 9.5vw;">ROT</h2>
 <h2 class="fw-bold p-2"style="font-size: 9.5vw;">Acceptance</h2>
        <h2 class="fw-bold p-2"style="font-size: 9.5vw;">Checklist</h2>

          </div>
        <br>
          <ul class="list-group" style="">
  <li class="list-group-item"style="background-color: inherit;border: none;" >
  <input type="text" class="form-control" placeholder="Name" id="ENGName">
</li>
  <li class="list-group-item" style="background-color: inherit;border: none;" >  <input type="text" class="form-control" placeholder="SiteID" id="SiteID"></li>
  <li class="list-group-item" style="background-color: inherit; border: none;   " >  <input type="text" class="form-control" onfocus="(this.type='date')" onblur="(this.type='text')" placeholder="Date"id="Date_1"></li>

</ul>

    </div>
     <br>
<div class="container-fluid d-flex "style="margin:0px;">



 <nav class="navbar p-2" style="margin-right: 10px; ">
  <dl class="nav d-flex " style="padding: 0px;" >

    <a class="nav-link" href="#!" onclick="opentab(event,'RAN_1') ">RAN</a>

	<a class="nav-link" href="#!"onclick="opentab(event,'Power_1') ">Power</a>


	<a class="nav-link" href="#!"onclick="opentab(event,'MW_1') ">Microwave</a>

</dl>
</nav>
<!--
<nav class="nav flex-column">
  <a class="nav-link active" aria-current="page" href="#">Outdoor</a>
  <a class="nav-link" href="#">Ran</a>
  <a class="nav-link" href="#">Power</a>
</nav>-->
<br> <!--class="table table-striped p-2" -->


<table class="table table-striped" id="RAN_1" style="" >

  <tr >
    <td style="display:block;">
  <h6 style="text-align:center;">  Outdoor</h6>
  </td>

  </tr>
  <tr>
    <td>
  </td>

  </tr>

<!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Antennas are not installed with Double nuts and installed between the two supports of the antenna bracket"
	id="Outdoor_snag_1" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_1">
Antennas are not installed with Double nuts and installed between the two supports of the antenna bracket
  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Antennas are not installed between the two supports of the antenna bracket"
	id="Outdoor_snag_2" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_2">
Antennas are not installed between the two supports of the antenna bracket
  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Antenna ports isolated using PVC isolated tape and 3M "
	id="Outdoor_snag_3" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_3">
Antenna ports isolated using PVC isolated tape and 3M

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Antenna height doesn't match with sf6"
	id="Outdoor_snag_4"  name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_4">
Antenna height doesn't match with sf6

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <!----------------------------------------------------------------------------------------------------------------------------->
  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Antenna azimuth doesn't match with sf6"
	id="Outdoor_snag_6" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_6">
Antenna azimuth doesn't match with sf6

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>


  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing the isolation cap for all the vacant ports of the antenna"
	id="Outdoor_snag_7" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_7">
Missing the isolation cap for all the vacant ports of the antenna

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing labels and colour code for the RF Port."
	id="Outdoor_snag_8" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_8">
Missing labels and colour code for the RF Port.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing antenna earth"
	id="Outdoor_snag_9" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_9">
Missing antenna earth

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing the systemization for the jumpers using clamps between the RRUs and the antennas."
	id="Outdoor_snag_10" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_10">
Missing the systemization for the jumpers using clamps between the RRUs and the antennas.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
   <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Wrong installation for the RRUs as they are not installed between the T suppports."
	id="Outdoor_snag_11" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_11">
Wrong installation for the RRUs as they are not installed between the T suppports.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing fixation the RRUs clamp to the bracket by double nuts (1800,700 and 2600)."
	id="Outdoor_snag_12"name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_12">
Missing fixation the RRUs clamp to the bracket by double nuts (1800,700 and 2600).



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing connection Each RRU to the earth bar using a single earth cable."
	id="Outdoor_snag_13" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_13">
Missing connection Each RRU to the earth bar using a single earth cable.



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing earth kit for the fiber of the RRUs outdoor."
	id="Outdoor_snag_14"name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_14">
Missing earth kit for the fiber of the RRUs outdoor.



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing Systemization for the power and fiber from the RRU to the end of the bracket using metal tie wrap."
	id="Outdoor_snag_15" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_15">
Missing Systemization for the power and fiber from the RRU to the end of the bracket using metal tie wrap.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
   <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing labels and colour code for the RRUs jumpers,fiber and power cables."
	id="Outdoor_snag_16" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_16">
Missing labels and colour code for the RRUs jumpers,fiber and power cables.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing Systemization for the power and fiber on the tower using clamps."
	id="Outdoor_snag_17" name="Outdoor_snags">
  <label class="form-check-label" for="Outdoor_snag_17">
Missing Systemization for the power and fiber on the tower using clamps.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

  <!----------------------------------------------------------------------------------------------------------------------------->

  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr >
    <td style="display:block;">
  <h6 style="text-align:center;">  Intdoor</h6>
  </td>

  </tr>
  <tr>
    <td>
  </td>

  </tr>

  <!----------------------------------------------------------------------------------------------------------------------------->
  <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing earth and fixation for the DCDU 16 D." id="Indoor_snag_1"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_1">
Missing earth and fixation for the DCDU 16 D.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="Missing earth and fixation for the DCDU 12B." id="Indoor_snag_2"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_2">
Missing earth and fixation for the DCDU 12B.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
DCDU 16D is not powered by using 4 *25 mm DC power cables with standard labels to the LLVD Bar." id="Indoor_snag_3"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_3">
DCDU 16D is not powered by using 4 *25 mm DC power cables with standard labels to the LLVD Bar.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
DCDU 16D is not Powered to the LLVD bar using 2*125A plug." id="Indoor_snag_4"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_4">
DCDU 16D is not Powered to the LLVD bar using 2*125A plug.



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
DCDU 12B is not powered by using 4 *16 mm DC power cables with standard labels to the LLVD Bar." id="Indoor_snag_5"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_5">
DCDU 12B is not powered by using 4 *16 mm DC power cables with standard labels to the LLVD Bar.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
DCDU 12B is not Powered to the LLVD bar using 2*63A plug." id="Indoor_snag_6" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_6">
DCDU 12B is not Powered to the LLVD bar using 2*63A plug.



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
BBU Is not earthed or fixed to the 19inch rack using 4 screws." id="Indoor_snag_7"name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_7">
BBU Is not earthed or fixed to the 19inch rack using 4 screws.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Labels for the fiber of BBU are not standard need to define (RRU type + Band + Sec )." id="Indoor_snag_8" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_8">
Labels for the fiber of BBU are not standard need to define (RRU type + Band + Sec ).



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing systemization for fiber on BBU & Power cables on both DCDUs." id="Indoor_snag_9" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_9">
Missing systemization for fiber on BBU & Power cables on both DCDUs.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing Double nuts for GPS antenna + earth and GPS connector Isulation." id="Indoor_snag_10" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_10">
Missing Double nuts for GPS antenna + earth and GPS connector Isulation.



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Cabinet is not fixed to the I-beam using Screws and double nuts." id="Indoor_snag_11" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_11">
Cabinet is not fixed to the I-beam using Screws and double nuts.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Cabinet is not earthed to the main earth bar using 25mm earth copper earth cable." id="Indoor_snag_12" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_12">
Cabinet is not earthed to the main earth bar using 25mm earth copper earth cable.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>


  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
All cabinet entrances are not isolated using silicone." id="Indoor_snag_13" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_13">
All cabinet entrances are not isolated using silicone.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Dc cables inside the tray are not covered using flexible (need the whole path)." id="Indoor_snag_14" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_14">
Dc cables inside the tray are not covered using flexible (need the whole path).

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Dc Power cables don't have earth kit and not connected to the Devices Main earth bar." id="Indoor_snag_15" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_15">
Dc Power cables don't have earth kit and not connected to the Devices Main earth bar.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The whole path of the Cable tray is not covered and not closed using foam." id="Indoor_snag_16" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_16">
The whole path of the Cable tray is not covered and not closed using foam.

  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>


  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
site floor is not clean." id="Indoor_snag_17" name="Indoor_snags">
  <label class="form-check-label" for="Indoor_snag_17">
site floor is not clean.




  </label></td>

  </tr>
    <!----------------------------------------------------------------------------------------------------------------------------->


</table>


<!------------------------------------------------------------------------------------------------------------------------------------->




<table class="table table-striped " id="Power_1" style=" "  >

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
No of Rectifiers is not matched with site SF6." id="Power_snag_1" name="Power_snags">
  <label class="form-check-label" for="Power_snag_1">
No of Rectifiers is not matched with site SF6.




  </label></td>

  </tr>
  <tr>
    <td>

  </td>

  </tr>

<!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Battery not installed in the rack using 4 Screws and missing the L support under the battery (if exists)." id="Power_snag_2" name="Power_snags">
  <label class="form-check-label" for="Power_snag_2">
Battery not installed in the rack using 4 Screws and missing the L support under the battery (if exists).



  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The cables from Battery to the DC bar are not 2*16mm standard and missing the heat shrinks and terminals on both sides." id="Power_snag_3" name="Power_snags">
  <label class="form-check-label" for="Power_snag_3">
The cables from Battery to the DC bar are not 2*16mm standard and missing the heat shrinks and terminals on both sides.





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The main CB inside the power meter panel is not original." id="Power_snag_4" name="Power_snags">
  <label class="form-check-label" for="Power_snag_4">
  The main CB inside the power meter panel is not original.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Cable lugs inside the Power meter panel is not pressed using hydraulic Press ." id="Power_snag_5" name="Power_snags">
  <label class="form-check-label" for="Power_snag_5">
Cable lugs inside the Power meter panel is not pressed using hydraulic Press .





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing The isolation of the cable entry of the Power meter panel with flexible and silicone." id="Power_snag_6" name="Power_snags">
  <label class="form-check-label" for="Power_snag_6">
Missing The isolation of the cable entry of the Power meter panel with flexible and silicone.





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The main PDP or the power meter panel not original." id="Power_snag_7" name="Power_snags">
  <label class="form-check-label" for="Power_snag_7">
The main PDP or the power meter panel not original.





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The main CB inside the PDP is not original." id="Power_snag_8" name="Power_snags">
  <label class="form-check-label" for="Power_snag_8">
The main CB inside the PDP is not original.





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
One of the following CB ( 2 MCB 63A 3PH ,1 40 A CB 3Ph, 2 16A CB 3PH and 1CB 16A 1PH) is not original." id="Power_snag_9" name="Power_snags">
  <label class="form-check-label" for="Power_snag_9">
One of the following CB ( 2 MCB 63A 3PH ,1 40 A CB 3Ph, 2 16A CB 3PH and 1CB 16A 1PH) is not original.






  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Cable lugs inside the PDP is not pressed using hydraulic Press ." id="Power_snag_10" name="Power_snags">
  <label class="form-check-label" for="Power_snag_10">
Cable lugs inside the PDP is not pressed using hydraulic Press .





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The entrance of PDP for all the cables closed using silicone." id="Power_snag_11" name="Power_snags">
  <label class="form-check-label" for="Power_snag_11">
The entrance of PDP for all the cables is not closed using silicone.






  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>

    <td></td>
  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing Terminals and labels for the cabinet Power cable  on 63A CB Rosetta." id="Power_snag_12" name="Power_snags">
  <label class="form-check-label" for="Power_snag_12">
Missing Terminals and labels for the cabinet Power cable  on 63A CB Rosetta.






  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The Main earth bar of the site Is standard ,galvanized and greased." id="Power_snag_13" name="Power_snags">
  <label class="form-check-label" for="Power_snag_13">
The Main earth bar of the site Is standard ,galvanized and greased.





  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing installation for the earth bits for the lightening rod and the equipment earth system." id="Power_snag_14" name="Power_snags">
  <label class="form-check-label" for="Power_snag_14">
Missing installation for the earth bits for the lightening rod and the equipment earth system.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
The ground tester reading is higher than 5 ohm for one of the earth bits." id="Power_snag_15" name="Power_snags">
  <label class="form-check-label" for="Power_snag_15">
The ground tester reading is higher than 5 ohm for one of the earth bits.




  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->




</table>
<!------------------------------------------------------------------------------------------------------------------------------------->



<table class="table table-striped" id="MW_1" >

  <tr >
    <td style="display:block;">
  <h6 style="text-align:center;">  Outdoor</h6>
  </td>

  </tr>
  <tr>
    <td>
  </td>

  </tr>

<!----------------------------------------------------------------------------------------------------------------------------->


 <tr>
    <td> <input class="form-check-input" type="checkbox" value="
	Dish antenna is not installed with Double nuts and installed between the two supports of the antenna bracket." id="MW_snag_1" name="MW_snags">
  <label class="form-check-label" for="MW_snag_1">
Dish antenna is not installed with Double nuts and installed between the two supports of the antenna bracket


  </label></td>

  </tr>

  <tr>
    <td></td>
  </tr>

<!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing earth for RAUs." id="MW_snag_2" name="MW_snags">
  <label class="form-check-label" for="MW_snag_2">
Missing earth for RAUs.


  </label></td>

  </tr>

  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing connect Link earth Bar to the main earth Bar." id="MW_snag_3" name="MW_snags">
  <label class="form-check-label" for="MW_snag_3">
Missing connect Link earth Bar to the main earth Bar.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing isolation for the IF connector outdoor." id="MW_snag_4" name="MW_snags">
  <label class="form-check-label" for="MW_snag_4">
Missing isolation for the IF connector outdoor.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing Metal RJ45 for the P&E and MNG cable outdoor(in case of E-band)." id="MW_snag_5" name="MW_snags">
  <label class="form-check-label" for="MW_snag_5">
Missing Metal RJ45 for the P&E and MNG cable outdoor(in case of E-band).


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing securing the Ethernet and fiber cables using flexable outdoor(in case of E-band)." id="MW_snag_6" name="MW_snags">
  <label class="form-check-label" for="MW_snag_6">
Missing securing the Ethernet and fiber cables using flexable outdoor(in case of E-band).


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing systemization for cables outdoor using metal tie wrap." id="MW_snag_7" name="MW_snags">
  <label class="form-check-label" for="MW_snag_7">
Missing systemization for cables outdoor using metal tie wrap.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing systemization for cables outdoor using metal tie wrap." id="MW_snag_17" name="MW_snags">
  <label class="form-check-label" for="MW_snag_17">
Missing systemization for cables outdoor using metal tie wrap.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing systemization for cables on the tower using clamps ." id="MW_snag_8" name="MW_snags">
  <label class="form-check-label" for="MW_snag_8">
Missing systemization for cables on the tower using clamps .


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
  <tr >
    <td style="display:block;">
  <h6 style="text-align:center;">  Indoor</h6>
  </td>

  </tr>
  <tr>
    <td>
  </td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
RSL or TX power is not matched with Link design." id="MW_snag_9" name="MW_snags">
  <label class="form-check-label" for="MW_snag_9">
RSL or TX power is not matched with Link design.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
RSL or TX power is not matched with Link design." id="MW_snag_10" name="MW_snags">
  <label class="form-check-label" for="MW_snag_10">
Link configuration is not matched with Link design.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Link performance or Xpic values are not in the acceptable range." id="MW_snag_11" name="MW_snags">
  <label class="form-check-label" for="MW_snag_11">
Link performance or Xpic values are not in the acceptable range.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


<tr>
    <td> <input class="form-check-input" type="checkbox" value="
RTN905 is not earthed or not fixed to the rack using 4 screws." id="MW_snag_12" name="MW_snags">
  <label class="form-check-label" for="MW_snag_12">
RTN905 is not earthed or not fixed to the rack using 4 screws.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->
<tr>
    <td> <input class="form-check-input" type="checkbox" value="
Missing earth Kit for the IF or Ethernet cables indoor." id="MW_snag_13" name="MW_snags">
  <label class="form-check-label" for="MW_snag_13">
Missing earth Kit for the IF or Ethernet cables indoor.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

 <tr>
    <td></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->

<tr>
    <td> <input class="form-check-input" type="checkbox" value="
RTN or Power injector not powered from 16A Plugs on BLVD Bar." id="MW_snag_14" name="MW_snags">
  <label class="form-check-label" for="MW_snag_14">
RTN or Power injector not powered from 16A Plugs on BLVD Bar.


  </label></td>

  </tr>
  <!----------------------------------------------------------------------------------------------------------------------------->


</table>

</div>
<button type="button" class="btn" onclick="convToPDF()">Save as PDF</button>


</body>
</html>

