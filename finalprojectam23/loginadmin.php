<html lang="en">
    <head>
        <meta charset="utf-8" />
        
        <title>Home | Registration and Login System </title>
        
        
 <style>
            .body
            {
                background-color:lightcoral; 
            }
           
             .container 
            {
                width:100%;
                float:right;
                font-size:23px;
                font-family:Times New Roman;
                text-decoration: underline solid white;

            }
            
            .menu
            {
                width:100%;
                float:left;
            }
            .menu ul
        {
            text-decoration:none;

        }
        .menu ul li {
            display:inline;

        }
        .menu ul li a {
            text-decoration:underline;
            font-family:Algerian;
            font-size:24px;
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
}
//.card .h2

{
    width:100%;
    float:left;
    font-size:23px;
    font-family:Charlemagne Std;
    font-color:#000000;

}

 
//.card2 .h2

{
    width:100%;
    float:left;
    font-size:23px;
    font-family:Charlemagne Std;
    font-color:#000000;

}
.card .h2

{
    width:40%;
    float:left;
    font-size:23px;
    font-family:Charlemagne Std;
    font-color:#000000;

}
 .card table
    {
        margin-left:250px;
        border:5px solid yellowgreen;
        font-family:Bookshelf Symbol 7 ;
        font-size:26px;
        color:black;
    }
        </style>
       
    </head>
    <body bgcolor="lightcoral">
        
        
       
            
                
                    <div class="container">
                        <h1><font color="white">BLUEBERRY CAFE( The Online Coffee Shop)</font></h1>
                        </div>
                    </div>
                    
                           
                            <div class="menu">
            
                <ul>
                    <li>
                    <a href="index.html">Home</a>
                </li>
                
                
            </ul>
        
        
    </div>
              
                        
        
                            


                             

    <div class="card">
       <form method="post">

<table width="218" border="5">

  <tr>
            <th>
                Name<font color="red"><sup>*</sup></font>
            </th>
        
            <th>
            <input type="text" name="name" size="50" placeholder="name">
        </th>
    </tr>

  <tr>
            <th>
                Contact<font color="red"><sup>*</sup></font>
            </th>
        
            <th>
            <input type="text" name="contact" size="50" placeholder="contact">
        </th>
    </tr>

  <tr>
            <th>
                City<font color="red"><sup>*</sup></font>
            </th>
        
            <th>
            <input type="text" name="city" size="50" placeholder="city">
        </th>
    </tr>
        <tr>
            <th>
                Pincode<font color="red"><sup>*</sup></font>
            </th>
        
            <th>
            <input type="text" name="pincode" size="50" placeholder="pincode">
        </th>
    </tr>
  <tr>

    <td>



<input type="submit" name="disp" value="Display Data"/>
<input type="submit" name="delete" value="Delete Data"/>
<input type="submit" name="update" value="Update Data"/>
<input type="submit" name="disp2" value="Display Order"/>
</td>

  </tr>

</table>

</form>
              
    </body>
</html>
<?php

//mysqli connectivity
$connect= new mysqli("localhost","root","","coffee") or die("ERROR:could not connect to the database!!!!");

extract($_POST);



//display data
if(isset($disp))
{

$query="select * from register";

$result=$connect->query($query);

echo "<table border=1>";

echo "<tr><th>Name</th><th>Contact</th><th>City</th><th>PINCODE</th></tr>";

while($row=$result->fetch_array())

{

echo "<tr>";

echo "<td>".$row['name']."</td>";

echo "<td>".$row['contact']."</td>";
echo "<td>".$row['city']."</td>";

echo "<td>".$row['pincode']."</td>";

echo "</tr>";

}

echo "</table>";

}
if(isset($disp2))
{

$query="select * from menu";

$result=$connect->query($query);

echo "<table border=1>";

echo "<tr><th>Name</th><th>Contact</th><th>Coffee</th><th>Snacks</th><th>Dessert</th></tr>";

while($row=$result->fetch_array())

{

echo "<tr>";

echo "<td>".$row['name']."</td>";

echo "<td>".$row['contact']."</td>";
echo "<td>".$row['coffee']."</td>";

echo "<td>".$row['snacks']."</td>";
echo "<td>".$row['dessert']."</td>";
echo "</tr>";

}

echo "</table>";

}

if(isset($delete))
{

$query="delete from register  where name='$name'";

if($connect->query($query))

{

echo 'congrates!! data deleted';

}

else

{

echo 'data not deleted '.$connect->error;

}

}
if(isset($update))
{

$query="update register set contact='$contact' where name='$name'";

if($connect->query($query))

{

echo 'congrates!! contact number updated';

}

else

{

echo 'contact number not updated '.$connect->error;

}
}
?>