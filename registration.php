<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $fullname=$_POST["fullname"];
    $email=$_POST["email"];
    $password=password_hash($_POST["password"],PASSWORD_BCRYPT);
    $contact=$_POST["contact"];
    $dob=$_POST["dob"];
    $address=$_POST["address"];
    $city=$_POST["city"];
    $usertype=$_POST["usertype"];
    $preferredvehicle=$_POST["preferredvehicle"];

    $sql = $conn -> prepare("insert into users(fullname,email,password,contact,dob,address,city,usertype,preferredvehicle)values (?,?,?,?,?,?,?,?,?) ");
    $sql ->bind_param("sssssssss",$fullname,$email,$password,$contact,$dob,$address,$city,$usertype,$preferredvehicle);

    if($sql -> execute()){
        header("Location:login.php");
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Registration Page</title>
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
            <h2 class="text-center my-">Registration Page</h2>

            <div
                class="container col-7 border rounded p-3"
            >
               <form action="" method="POST">
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="fullname"
                        id=""
                        aria-describedby="helpId"
                        placeholder="name"
                    />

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
                            name="password"
                            id=""
                            placeholder="password"
                        />
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Contact Number</label>
                        <input
                            type="text"
                            class="form-control"
                            name="contact"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >10 Digit Contact Number</small
                        >
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Date of Birth</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dob"
                            id=""
                            aria-describedby="helpId"
                            placeholder="YYYY/MM/DD"
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">User Type</label>
                        <div class="dropdown">
                        <button
                            class="btn btn-secondary dropdown-toggle"
                            type="button"
                            name="usertype" 
                            id="triggerId"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            Dropdown
                        </button>
                        <div class="dropdown-menu" aria-labelledby="triggerId">
                            <a class="dropdown-item" href="#">Individual</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Business</a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Preferred Vehicle</label>
                        <div class="dropdown">
                        <button
                            class="btn btn-secondary dropdown-toggle"
                            type="button"
                            name="usertype" 
                            id="triggerId"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            Dropdown
                        </button>
                        <div class="dropdown-menu" aria-labelledby="triggerId">
                            <a class="dropdown-item" href="#">Two Wheeler</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Four Wheeler</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Commercial</a>
                        </div>
                    </div>
                    </div>
                    
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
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
