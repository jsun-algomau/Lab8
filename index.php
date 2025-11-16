<?php
$title = "";
require_once './includes/header.php';
?>

<div class="container mt-4">   

<form class="row g-3" method="post" action="receive.php">

    <div class="col-md-12">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>

    <div class="col-md-12">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">City</label>
        <input type="text" class="form-control" name="city" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Province</label>
        <select class="form-select" name="province" required>
            <option selected>Choose...</option>
            <option>Alberta</option>
            <option>British Columbia</option>
            <option>Manitoba</option>
            <option>New Brunswick</option>
            <option>Newfoundland and Labrador</option>
            <option>Northwest Territories</option>
            <option>Nova Scotia</option>
            <option>Nunavut</option>
            <option>Ontario</option>
            <option>Prince Edward Island</option>
            <option>Quebec</option>
            <option>Saskatchewan</option>
            <option>Yukon</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Area Code</label>
        <input type="text" class="form-control" name="postal_code" required>
    </div>

    <div class="col-12">
        <button type="submit"
                class="btn"
                style="background-color:#6f42c1; border-color:#6f42c1; color:white; padding:6px 16px;">
            Submit
        </button>
    </div>

</form>


<div class="row mt-3">
    <div class="col-12">
        <a href="viewrecords.php"
           class="btn w-100"
           style="background-color:#17a2b8; color:white; border:none;">
            View Records
        </a>
    </div>
</div>


<div class="row mt-2 mb-5">
    <div class="col-2">
        <button class="btn w-100"
                style="background-color:#d4edda; color:#155724; border:1px solid #c3e6cb;">
            Primary Key
        </button>
    </div>
    <div class="col-10">
        <button class="btn w-100"
                style="background-color:#dc3545; border-color:#dc3545; color:white;">
            To delete a record, click this button
        </button>
    </div>
</div>

</div> 

<?php require_once './includes/footer.php'; ?>

