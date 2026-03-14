<?php 
class subscribers
{
	private $table = "subscribers";
	private $conn;

	//all properties
	public $id;
	public $email;
	public $verified_token;
	public $status;
	public $created_at;
	public $updated_at;

	//conn db
	public function __construct($db)
	{
		$this->conn = $db;
	}

	// read all
	public function readAll()
	{
		$sql = "SELECT * FROM  $this->table
				WHERE status = 1";

		$stmt = $this->conn->prepare($sql);
		$stmt->execute();
		return $stmt;
	}

	// read 
	public function read()
	{
		$sql = "SELECT * FROM  $this->table
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		$stmt->execute();
		if($stmt->rowCount()>0)
		{
			$row = $stmt->fetch();
			$this->email = $row['email'];
			$this->verified_token = $row['verified_token'];
			$this->status = $row['status'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	// check user register
	public function checkRequestSubscriber(){
		$sql = "SELECT * FROM $this->table
				WHERE email = :get_email_request";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_email_request",$this->email);
		$stmt->execute();
		return $stmt;
	}

	// check user verified
	public function checkRequestVerified(){
		$sql = "SELECT * FROM $this->table
				WHERE verified_token = :get_token";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_token",$this->verified_token);
		$stmt->execute();
		return $stmt;
	}

	// create
	public function create()
	{
		$sql = "INSERT INTO  $this->table
				SET email = :get_email,
					verified_token = :get_verified_token,
					status = 1,
					created_at = :get_created_date,
					updated_at = :get_updated_date";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_verified_token",$this->verified_token);
		$stmt->bindParam(":get_created_date",$this->created_at);
		$stmt->bindParam(":get_updated_date",$this->updated_at);

		if($stmt->execute())
		{
			return true;
		}
	}

	// update
	public function update()
	{
		$sql = "UPDATE  $this->table
				SET email = :get_email,
					verified_token = :get_verified_token,
					status = :get_status,
					updated_at = :get_updated_date
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		$stmt->bindParam(":get_email",$this->email);
		$stmt->bindParam(":get_verified_token",$this->verified_token);
		$stmt->bindParam(":get_status",$this->status);
		$stmt->bindParam(":get_updated_date",$this->updated_at);
		if($stmt->execute())
		{
			return true;
		}
	}

	// delete
	public function delete()
	{
		$sql = "DELETE FROM  $this->table
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);

		if($stmt->execute())
		{
			return true;
		}
	}
}
 ?>