<?php 
class blogs
{
	private $table = "blogs";
	private $conn;

	//all properties
	public $title;
	public $content;
	public $image;
	public $status;
	public $id_category;
	public $id_user;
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
		$sql = "SELECT * FROM  $this->table";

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
			$this->title = $row['title'];
			$this->content = $row['content'];
			$this->image = $row['image'];
			$this->status = $row['status'];
			$this->id_category = $row['id_category'];
			$this->id_user = $row['id_user'];
			$this->created_at = $row['created_at'];
			$this->updated_at = $row['updated_at'];
		}
	}

	// create
	public function create()
	{
		$sql = "INSERT INTO  $this->table
				SET title = :get_title,
					content = :get_content,
					image = :get_image,
					status = 1,
					id_category = :get_id_category,
					id_user = :get_id_user,
					created_at = :get_created_date,
					updated_at = :get_updated_date";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_content",$this->content);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_id_category",$this->id_category);
		$stmt->bindParam(":get_id_user",$this->id_user);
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
				SET title = :get_title,
					content = :get_content,
					image = :get_image,
					status = :get_status,
					id_category = :get_id_category,
					id_user = :get_id_user,
					updated_at = :get_updated_date
				WHERE id = :get_id";

		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":get_id",$this->id);
		$stmt->bindParam(":get_title",$this->title);
		$stmt->bindParam(":get_status",$this->status);
		$stmt->bindParam(":get_content",$this->content);
		$stmt->bindParam(":get_image",$this->image);
		$stmt->bindParam(":get_id_category",$this->id_category);
		$stmt->bindParam(":get_id_user",$this->id_user);
		$stmt->bindParam(":get_updated_date",$this->updated_date);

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