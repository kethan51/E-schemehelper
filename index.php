<?php
include 'db.php';

$results = null;

if(isset($_POST['search']))
{
    $age = $_POST['age'];
    $category = $_POST['category'];
    $income = $_POST['income'];


    $query = $query = "SELECT * FROM scheme
          WHERE age <= '$age'
          AND category = '$category'
          AND income_limit >= '$income'";

    $results = mysqli_query($conn, $query);

    echo mysqli_error($conn);

    $results = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Government Scheme Helper</title>

    <style>

        body{
            font-family: Arial;
            background:#e8f5e9;
            margin:0;
            padding:0;
        }

        .container{
            width:80%;
            margin:auto;
            margin-top:30px;
        }

        .form-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px lightgray;
        }

        h1{
            text-align:center;
            color:#2e7d32;
        }

        label{
            font-weight:bold;
            color:#2e7d32;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            background:#4caf50;
            color:white;
            padding:12px 20px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#388e3c;
        }

        .scheme-box{
            background:white;
            padding:20px;
            margin-top:20px;
            border-left:6px solid #4caf50;
            border-radius:8px;
            box-shadow:0px 0px 5px lightgray;
        }

        a{
            color:blue;
            text-decoration:none;
            font-weight:bold;
        }

        ul{
            padding-left:20px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="form-box">

        <h1>Government Scheme Helper</h1>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Age</label>
            <input type="number" name="age" required>

            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>

            <label>Category</label>
            <select name="category" required>
                <option value="">Select</option>
                <option>Student</option>
                <option>Farmers</option>
                <option>Women</option>
                <option>Families</option>
                <option>Workers</option>
                <option>Socialwelfare</option>
            </select>

            <label>Annual Income(in lakhs)</label>
            <input type="number" 
                    name="income"
                    step="0.1"
                    placeholder="Example :2.5"
                    required >
                <p style="color : red;font-size : 14px;margin-top :5px;">
                    Note:Most Government schemes are applicable for families with annual income below 3 lakhs.</p>

            <label>Occupation</label>
            <input type="text" name="occupation" required>

            <button type="submit" name="search">
                Find Schemes
            </button>

        </form>

    </div>

<?php

if($results && mysqli_num_rows($results) > 0)
{
    while($row = mysqli_fetch_assoc($results))
    {
?>

    <div class="scheme-box">

        <h2><?php echo $row['scheme_name']; ?></h2>

        <p>
            <b>Category:</b>
            <?php echo $row['category']; ?>
        </p>

        <p>
            <b>Eligibility:</b>
            <?php echo $row['eligibility']; ?>
        </p>

        <p>
            <b>Benefits:</b>
            <?php echo $row['benefits']; ?>
        </p>

        <p>
            <b>Minimum Age:</b>
            <?php echo $row['age']; ?>
        </p>

        <p>
            <b>Income Limit:</b>
            <?php echo $row['income_limit']; ?>
        </p>

        <p><b>Required Documents:</b></p>

        <ul>

            <?php

            $docs = explode(",", $row['required_documents']);

            foreach($docs as $doc)
            {
                echo "<li>$doc</li>";
            }

            ?>

        </ul>

        <p>
            <a href="<?php echo $row['officiallink']; ?>" target="_blank">
                Know more and apply
            </a>
        </p>

    </div>

<?php
    }
}
else if(isset($_POST['search']))
{
    echo "<div class='scheme-box'><h3>No Schemes Found</h3></div>";
}
?>

</div>

</body>
</html>