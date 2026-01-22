<?php


class DB {
	
	public $connection;
	
	public function __construct ()
	{
		
		$this->connection = mysqli_connect("localhost", "root", "", "web_shop2");
		
	}
	
	public function close(): void
	{
	    if ($this->connection) {
	        $this->connection->close();
	    }
	}
	
	
	
}


