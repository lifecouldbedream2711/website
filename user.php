<?php
require_once 'DB.php';
class User {
    private $db;

    public function __construct() {
        $this->db = new DB();
    }

    public function getAllUsers($limit,$offset) {
        $limiti=(int)$limit;
        $offseti=(int)$offset;
        $sql = "SELECT * FROM users order by id limit $limiti OFFSET $offseti ";
        return $this->db->execute($sql);
    }
    public function countAll() {
        $sql = "SELECT count(*) FROM users";
        $result=$this->db->execute($sql);
        return (int)$result[0]['count(*)'];
    }
    public function create($data){
        $sql='INSERT INTO users (name, email, password) values (:name, :email, :password)';
        $user=$this->db->execute($sql,$data);
    }
    public function getUsers($id) {
        $sql = "SELECT * FROM users WHERE id=:id";
        $data=['id'=>$id];
        $user=$this->db->execute($sql,$data);
        return count($user)>0?$user[0]:[];
    }
    public function updateUser($data){
        $sql = "UPDATE USERs SET name=:name, email=:email, password=:password WHERE id=:id";
        $this->db->execute($sql,$data);
    }
    public function deleteUser($id){
        $sql = "DELETE FROM users WHERE id=:id";
        $data=['id'=>$id];
        $this->db->execute($sql,$data);
    }
    public function login($data){
        $sql = "SELECT * FROM users WHERE email=:email and password=:password";
        $user=$this->db->execute($sql,$data);
        return count($user)>0?$user[0]:[];
    }
    public function find($email){
        $sql = "SELECT * FROM users WHERE email=:email";
        $data=['email'=>$email];
        $user=$this->db->execute($sql,$data);
        return count($user)>0;
    }
    public function search($name,$limit,$offset){
        $limiti=(int)$limit;
        $offseti=(int)$offset;
        $sql = "SELECT * FROM users WHERE name LIKE CONCAT('%', :name, '%') limit $limiti offset $offseti";
        $data=['name'=>$name];
        $user=$this->db->execute($sql,$data);
        return $user;
    }
     public function countSearch($name) {
        $sql = "SELECT count(*) FROM users WHERE name LIKE CONCAT('%', :name, '%')";
        $data=[
            'name'=>$name
        ];
        $result=$this->db->execute($sql,$data);
        return (int)$result[0]['count(*)'];
    }
}