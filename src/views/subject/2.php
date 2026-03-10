<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileType = $_POST['file_type'];

    // 获取文件
    $file = $_FILES['fbx_file'];

    // 检查表单项是否为空
    if (empty($file['name']) || empty($fileType)) {
        echo "请填写所有的表单项";
    } else {
        // 验证文件是否上传成功
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo '文件上传失败';
            exit;
        }

        // 根据选择调用相应的处理程序
        if ($fileType === '2D') {
         // 检查文件类型是否为 JPG 或 PNG
		$allowedTypes = ['image/jpeg', 'image/png','image/jpg'];
		if (!in_array($file['type'], $allowedTypes)) {
		    echo '文件格式不正确，仅支持 JPG 和 PNG 格式。';
		    exit;
		}
	
		// 读取文件内容并解析数据
		$imageData = file_get_contents($file['tmp_name']);
		parseImageData($imageData,$file['name'],$file['tmp_name']);
        } else {
            echo "无效的文件类型".$fileType;
        }
    }
}

function parseImageData($imageData,$fileName,$tmpFilePath) {
    // 2D
    $imageInfo = getimagesizefromstring($imageData);
    $width = $imageInfo[0];
    $height = $imageInfo[1];
    $mime = $imageInfo['mime'];

    // 提取文件名部分（不包含后缀）
    $filenameWithoutExtension = pathinfo($fileName, PATHINFO_FILENAME);

    // 保存文件到指定路径
    $uploadDirectory = 'resource/';
    $uploadPath = $uploadDirectory . $fileName;
    if (move_uploaded_file($tmpFilePath, $uploadPath)) {
        echo '文件上传成功'. '<br>';
    }else {
        echo '文件上传失败'. '<br>';
    }

    // 输出文件名和路径
    echo '文件名: ' . $fileName . '<br>';
    echo '文件路径: ' . $uploadPath . '<br>';
    echo 'width：'.$width. '<br>';
    echo 'height：'.$height. '<br>';
    echo '格式'.$mime. '<br>';
    echo '国家'.$filenameWithoutExtension. '<br>';
    $host = '47.93.252.180';
    $username = 'root';
    $password = 'hui.1234';
    $database = 'parse';
  
    $conn = mysqli_connect($host, $username, $password, $database);
    if (!$conn) {
      die('数据库连接失败: ' . mysqli_connect_error());
    }
    // 插入顶点数量、材质数量、贴图模式和文件名
    $sql = "INSERT INTO parse_img (name,format,image,width, height,nation) VALUES ('$fileName','$mime','http://47.93.252.180/fastAdmin/$uploadPath','$width', '$height','$filenameWithoutExtension')";
  
    if (mysqli_query($conn, $sql)) {
      echo 'parse_img数据已成功存入数据库';
      $sqls = "INSERT INTO parse_imgA (name) VALUES ('$fileName')";
    } else {
      echo 'parse_img存入数据库时发生错误: ';
    }
    if (mysqli_query($conn, $sqls)) {
      echo 'parse_imgA数据已成功存入数据库';
    } else {
      echo 'parse_imgA存入数据库时发生错误: ';
    }
  
    // 关闭数据库连接
    mysqli_close($conn);
}
?>