<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        $name = "Muhammad Taufik";
        $matric = "AI250101";
        $course = "Information Security";
        $yearOfStudy = "Year 2";
        $address = "Kolej Kediaman Taman Universiti, UTHM";
    ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo $matric; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo $yearOfStudy; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>
</body>
</html>