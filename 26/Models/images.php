<?php
declare(strict_types = 1);
require_once 'DB.php';

class images extends DB
{
	const ALLOWED_EXTENSIONS = ["jpg","jpeg","png","gif"];
	
	const MAX_FILE_SIZE = 2*1024*1024;
	
	const MAX_IMAGE_HEIGHT = 1024;
	const MAX_IMAGE_WIDTH = 768;
	
	
	
	public function upload( string $image, string $finalName, string $destination): void
	{
		
		$finalDestination = $destination."/".$finalName;
		move_uploaded_file($image, $finalDestination);
				
	}
	
	
	public function isValidSize(int $size): bool
	{
	return $size <= self::MAX_FILE_SIZE;
	}
	
	
	public function generateRandomName(string $extension):string
	{
		return uniqid().".".$extension;	
	}
	
	
	public function isValidExtension ( string $extension): bool
	{
		return in_array($extension, self::ALLOWED_EXTENSIONS);
	}
	
	
	public function isValidProportion(int $width, int $height) : bool
	{
		return $width <= self::MAX_IMAGE_WIDTH && $height <= self::MAX_IMAGE_HEIGHT ;
	}
	
	
	
	public function createUploadDir($uploadDir)
	{
		if (!is_dir($uploadDir)) {
			mkdir($uploadDir, 0755, true);
		}
	}
	
	public function saveToDatabase($imageName)
	{
		
		$imageNameEscaped = $this->connection->real_escape_string($imageName);
		$query = "INSERT INTO Images (image) VALUES ('$imageNameEscaped')";
		
		if (!$this->connection->query($query)) {
			throw new Exception("Database error: " . $this->connection->error);
		}
		
		return true;
	}
	
	public function getAllImages(): array
	{
	    $result = $this->connection->query("SELECT * FROM images");
	    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
	}


}





