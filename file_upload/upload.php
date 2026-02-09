
<?php
if (isset($_POST['Upload'])) {

    $filename  = $_FILES['myfile']['name'];
    $temp_name = $_FILES['myfile']['tmp_name'];
    $folder    = "uploads/" . $filename;

    move_uploaded_file($temp_name, $folder);
    if(!empty($_FILES['myfile'])) {
        echo "<p style='color:green'>File uploaded successfully</p>";
        echo "<a href='download.php?file=$filename'>
                <button>Download File</button>
              </a>";
    } else {
        echo "<p style='color:red;'>File upload failed!</p>";
    }
}
?>

