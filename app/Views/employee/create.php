<h2>Add Employee</h2>

<form method="post" action="<?= base_url('employee/store') ?>">

    <input type="text" name="first_name" placeholder="First Name" required><br><br>
    <input type="text" name="last_name" placeholder="Last Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="email" name="email_id" placeholder="Email" required><br><br>
    <input type="text" name="desigination" placeholder="Desigination" required><br><br>
    <input type="number" name="contact_no" placeholder="Contact Number" required><br><br>
    <input type="text" name="city" placeholder="City" required><br><br>
    <button type="submit">Save</button>

</form>