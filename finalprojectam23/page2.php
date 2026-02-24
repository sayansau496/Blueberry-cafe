<!DOCTYPE html>
<html>
<head>
	
	<title>Business Website</title>
	<style>
		body
		{
			background-image:url("shop.webp");
			
		}
		//.head
		{
			width:100%;
			float:left;
		}
		//.logo
		{
			width:30%;
			float:left;
		}
		
		.logotxt
		{
			width:40%;
			float:left;
		}
		.logotxt h1
		{
			color:#ff0000;
			font-family:Lucida Calligraphy;
			font-size:60px;
			border:2px solid yellow;

		}
		.logotxt h1:hover
		{
			color:#00ff00;
		}
		.menu 
		{
			background-color:#000;
			float:left;
			width:200%;
			
		}
		.menu ul
		{
			text-decoration:none;

		}
		.menu ul li {
			display:inline;

		}
		.menu ul li a {
			text-decoration: none;
			font-family:Charlemagne Std;
			font-size:20px;
			margin-left:10px;


		}
		.menu ul li a:hover
		{
			color:#ff0;
		}
		    @media screen and (max-width:800px) {
  .menu ul li {
    width: 100%; /* The width is 100%, when the viewport is 800px or smaller */
  }
}
@media screen and (max-width:800px) {
  .buynow{
    width:50%;
    text-align:center; /* The width is 100%, when the viewport is 800px or smaller */
  }
}
//.main h1
		{
			width:100%;
			float:left;
			font-size:60px;
			font-family:Algerian;
			color:#ffffff;
		}
		//.image
		{
			width:50%;
			float:right;
		}

//.main p
{
	width:50%;
	float:right;
	color:#ffffff;
	font-size:20px;
	font-family:Lucida Calligraphy;
}
    
   

    
    

		//.slider
		{
			float:left;
			width:100%;
			height:500px;
			/*clip path:polygon(72% 0, 100% 0, 100% 100%, 0 100%, 0% 38%);*/
			/*background color:red*/
		}
		//.slider img
		{
			height:450px;
			width:100%;
			/*clip path:polygon(72% 0, 100% 0, 100% 100%, 0 100%, 0% 38%);*/
			position:relative;
			bottom:10px;
		}
		<img class="myslides" src="1.jpg">
		<img class="myslides" src="2.jpg">
		<img class="myslides" src="3.webp">
		<img class="myslides" src="4.avif">
		<img class="myslides" src="5.jpg">
		<!--end slider-->

		//.home
		{
			width:100%;
			float:left;

		}
		//.home h3
		{

			text-align:center;
			font-family:Algerian;
			color:#FF4500;

		}
		//.banner img
		{
			height:600px;
			width:100%;
		}

		//.desc h3:hover
		{
			color:#6600ff;
		}
		
		

		
		.footer
		{
			width:100%;
			float:left;
			
		}
		.menu2
		{
			width:20%;
			float:left;
			margin-left:50px;

		}
        .menu2 li{
        	
           list-style:none;
           margin:0;
           padding:0;
           width:60%;
           
        }
        .menu2 li a{
        	color:#0000ff;
        }

        .menu2 li a:hover
        {
        	color:red;
        }
        .banner {
  position: relative;
  width: 100%;
}


//.image {
  opacity: 1;
  display: block;
  width: 100%;
  height: auto;
  transition: .5s ease;
  backface-visibility: hidden;
}

//.bannertxt {
  transition: .5s ease;
  opacity: 0;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  text-align: center;
}



//.banner:hover .image {
  opacity: 0.6;
}

//.banner:hover .bannertxt {
  opacity: 1;
}

//.text {
  //background-color: #04AA6D;
  color:#F5C26B;
  font-family:Brush Script Std;
  font-size: 32px;
  padding: 16px 32px;
}
    
    //.buynow
    {
    	margin-left:50px;
    	border:2px solid white;
    	font-size:20px;
    	font-family:Cooper Std Black;
    }
    //.buynow:hover
    {
    	background-color:red;
    	color:white;
    }
    //.model h4
    {
    	width:80%;
    	float:right;
    	color:#ffffff;
    	font-size:30px;
    	font-family:Algerian;
    	text-decoration:underline;  
    }
    //.model h4:hover
    {
    	color:#ff0000;
    }
   // .gallery
    {
    	width:30%;
    	float:left;
    }
    //.gal
    {
    	width:25%;
    	float:left;
    	margin-left:50px;
    	

    }
    //.gal img
    {
    	height:300px;
    	width:300px;
    	opacity:0.8;


    }
    //.gal img:hover
    {
    	border:5px solid chocolate;
    	opacity:1;
    	transform: translate(10deg);
    }
    .enquiry
    {
    	text-align: center;
         width:100%;
    	float:left;
    	
    }
    .enquiry table
    {
    	margin-left:250px;
    	border:5px solid blue;
    	font-family: Times New Roman;
    	font-size:20px;
    	color:black;
    }
    @media screen and (max-width:800px) {
  .enquiry table{
    width:50%;
    text-align:center;
    margin-left:0px; /* The width is 100%, when the viewport is 800px or smaller */
  }
}
.menu 
{
  float:left;
  width:100%;
}
.menu table tr th a
{
  text-decoration:none;
  color:;
}
    .button {
  background-color: #4CAF50;
  border: none;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}
	</style>

	<script>
		var myIndex=0;
		function automation()
		{
			var i;
			var x=document.getElementsByClassName("myslides");
			for(i=0;i<x.length;i++){
				x[i].style.display="none";
			}
			myIndex++;
			if(myIndex>x.length){
			myIndex=1	
			}
			x[myIndex-1].style.display="block";
			setTimeout(automation,3000);

		}
		
	</script>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body onload="automation()">
	<body


	
		
		<div class="logotxt">
			<h1>Blueberry Cafe</h1>
		</div>
	</div>
	<!-- 	<div class="menu">
			
				<ul>
					<li>
					<a href="index.html">Home</a>
				</li>
				
				<li>
					<a href="index.html">About</a>
				</li>
				<li>
				<a href="menu.html">Menu</a>
				</li>
				<li>
				<a href="gallery.html">Gallery</a>
				</li>
				
				 <li>
				<a href="book.html">Book</a>
				</li>
				<li>
				<a href="admin.html">Admin</a>
			</li>
			</ul>
		
	</div> -->
	
   	<div class="enquiry">
   		<form method="post">
   		<table>
   			<tr>
   			<th colspan="2">
   				BOOKING FORM
   			</th>
   		</tr>
   		<tr>
   			<th>
   				Name<font color="red"><sup>*</sup></font>
   			</th>
   		
   			<th>
   			<input type="text" name="name" size="50" placeholder="name" required>
   		</th>
   	</tr>
<tr>
   			<th>
   				Contact<font color="red"><sup>*</sup></font>
   			</th>
   		
   			<th>
   			<input type="text" name="contact" size="50" placeholder="phone" required>
   		</th>
   	</tr>
   	
    <tr>
        <th>
          Coffee Choice<font color="red"><sup>*</sup></font>
        </th>
      
        <th>
        <select id="coffee" name="coffee" class="form-control">
                <option value="hot coffee">Hot Coffee</option>
                <option value="cold coffee ">Cold Coffee</option>
                <option value="classic filter coffee">Classic Filter Coffee</option>
                <option value="cappuccino">Cappuccino(Reg/King)</option>
                <option value="cafe latte ">Cafe Latte(Reg/King)</option>
                <option value="black coffee ">Black Coffee </option>
                <option value="cafe americano">Cafe Americano</option>
                 </select>
      </th>
    </tr>
    <tr>
        <th>
          Snacks<font color="red"><sup>*</sup></font>
        </th>
      
        <th>
        <select id="snacks" name="snacks" class="form-control">
                <option value="spring roll">Spring Roll</option>
                <option value="club sandwich ">Club Sandwich</option>
                <option value="french fries">French Fries</option>
                <option value="chilly garlic toast">Chilly Garlic Toast</option>
                <option value="cheese sandwich ">Cheese Sandwich(Reg/King)</option>
                <option value="veg cutlet ">Veg Cutlet </option>
                <option value="bread samaso">Bread Samaso</option>
                <option value="double decker sandwich">Double Decker Sandwich</option>
                <option value="chicken spring roll">Chicken Spring Roll</option>
                <option value="crispy chicken ">Crispy Chicken</option>
                <option value="chicken lollipop">Chicken Lollipop</option>
                <option value="fish fry">Fish Fry</option>
                <option value="Paper Wrapchicken ">Paper Wrapchicken(Reg/King)</option>
                <option value="chicken cutlet ">Chicken Cutlet </option>
                <option value="prawn samaso">Prawn Samaso</option>
                <option value="egg chicken roll">Egg Chicken Roll</option>
                 </select>
      </th>
    </tr>
     <tr>
        <th>
          Dessert<font color="red"><sup>*</sup></font>
        </th>
      <th>
    <select id="dessert" name="dessert" class="form-control">
                <option value="blueberry cupcake ">Blueberry Cupcake </option>
                <option value="Cheesecake ">Cheesecake</option>
                <option value="Chocolate Milkshake">Chocolate Milkshake(Orea/Strawberry/Caramel) </option>
                <option value="Icecream">Icecream(Cornetto/Vanilla/Chocobar)</option>
                <option value="red velvet pastry ">Red Velvet Pastry</option>
                <option value="Carrot Cake">Carrot Cake(Slice) </option>
                <option value="Cookies">Cookies </option>
                <option value="Brownies"> Brownies</option>
                 </select>
      </th>
    </tr>

   	<tr>
   		<th>
   			Message
   		</th>
   		<th>
   			<textarea rows="10" cols="40" placeholder="Message"></textarea>
   		</th>
   	</tr>

               
   		<th colspan="2">
   			<input type="submit" name="btn" class="button" value="Submit">
   		</th>
   	</tr>
   </table>
 </form>

   </div>
   	
   </body>
   	</html>
   	<?php



//mysqli connectivity
$connect= new mysqli("localhost","root","","coffee") or die("ERROR:could not connect to the database!!!!");

extract($_POST);

if(isset($btn))
{

$query="insert into menu values('$name','$contact','$coffee','$snacks','$dessert')";

if($connect->query($query))

{

echo 'congrates!! data saved';

}

else

{

echo 'data not saved '.$connect->error;

}

}



?>