<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email=$_POST["email"];
    $pass=$_POST["pass"];

    $sql = $conn -> prepare("select user_id,fullname,password from users where email=?");
    $sql ->bind_param("s",$email);
    $sql ->execute();
    $row = $sql -> get_result();
    $result = $row ->fetch_assoc();
    
    if($row && password_verify($pass,$result["password"])){
        $_SESSION["user_id"]= $result["user_id"];      
        $_SESSION["fullname"] = $result["fullname"];
        header("Location:dashboard.php");
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Login Page</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>

        <div
            class="container"
        >
            <h2 class="text-center my-3">Login Page</h2>

            <div
                class="container col-7 border rounded p-3"
            >
               <form action="" method="POST">


                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder="email"
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            placeholder="password"
                        />
                    </div>
                    
                    <button
                        type="Submit"
                        class="btn btn-primary"
                    >
                        Login
                    </button>
                    
                    
                </div>
                
               </form>
            </div>
            

        </div>
        

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
