
<?php
$error=[];

if($_SERVER['REQUEST_METHOD']=='POST'){

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){

        if($_FILES['image']['size']<=500*1024){

            $types=[
                'image/png',
                'image/jpeg'
            ];

            if(in_array($_FILES['image']['type'],$types)){

                if(!is_dir('images')){
                    mkdir('images');
                }

                $extension=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));

                $filename=uniqid().".".$extension;

                if(move_uploaded_file($_FILES['image']['tmp_name'],'images/'.$filename)){
                    echo "Profile image uploaded successfully.";
                }else{
                    $error['image']="Failed to upload image.";
                }

            }else{
                $error['image']="Only PNG and JPEG/JPG files are allowed.";
            }

        }else{
            $error['image']="Maximum file size is 500 KB.";
        }

    }else{
        $error['image']="Please select an image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Image Upload</title>
</head>
<body>

<h2>Upload Profile Image</h2>

<form method="post" enctype="multipart/form-data">

    <input type="file" name="image" required>
    <br><br>

    <?php echo $error['image']??''; ?>

    <br><br>

    <input type="submit" value="Upload Image">

</form>

</body>
</html>
