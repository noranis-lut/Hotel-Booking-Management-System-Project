<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hogwarts Palace</title>
    <script src =https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@600&display=swap');
            *{
                font-family: 'Source Sans Pro',sans-serif;
                letter-spacing: 4px;
                margin: 0;
                padding: 0;  
            }

            body{
                background-image: url(https://i.pinimg.com/originals/a3/a8/06/a3a80668b75f54b79439aa7356dc0ea4.jpg); 
                background-size: cover;
                
            }

            .logo{
                display:flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                text-align: center;
               
            }
            .logo img{
                width:30%;
                height:auto;
            }
            header{
                padding-top:10px;
               
               
            }
            .back{
                float:right;
            }
            .container{
                display:flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                text-align: center;
               
            }

    
            .btn{
                width: 300px;
                height: 50px;
                border: none;
                color:white;
                padding-top: 20px;
                padding-bottom: 5px;
                font-size: 2rem;
                text-decoration: none;
                background-color: rgb(0,0,0);
                border-radius: 40px;
                box-shadow: inset 0 0 0 0 #ffbff3;
                transition: ease-out 0.3s;
                outline: none;
                margin-right: 50px;
            }
            
            .btn:hover{
                box-shadow: inset 300px 0 0 0 #ffbff3;
                cursor: pointer;
                color: #262626;
            }
            
            .btnback{
                letter-spacing: 1px;
                width: 250px;
                height: 20px;
                border: none;
                color:white;
                padding-right:5px;
                padding-left:5px;
                padding-top: 5px;
                padding-bottom: 5px;
                font-size: 20px;
                text-decoration: none;
                background-color: rgb(0,0,0);
                border-radius: 15px;
                box-shadow: inset 0 0 0 0 #ffbff3;
                transition: ease-out 0.3s;
                outline: none;
                margin-right: 50px;
            }
            
            .btnback:hover{
                box-shadow: inset 300px 0 0 0 #ffbff3;
                cursor: pointer;
                color: #262626;
            }
             h1 {
                padding-top:20px;
                text-align: center;        
                font-size: 50px;
                text-transform: uppercase;
                color: black;
             }
            h1 span{
                 color:white;
            }
    </style>

</head>
<body>

<h1> SYSTEM LOGIN <span class="typing"></span></h1>
    <div class="logo">
    <img src="images/transparent.png" alt="logo hogwarts">
    </div>
   
    
        <div class="container">
        <a href="admin/login.php" class="btn">ADMIN LOGIN</a><br>
        <a href="signin.php" class="btn">USER LOGIN</a>     
        </div>
       

    <script>  
        var typed = new Typed(".typing",{
        strings: ["AS HOGWARTS USER","AS HOGWARTS ADMIN"] ,
        typeSpeed:100,
        backSpeed:60,
        loop: true
    });
    </script>
</body>
</html>