<?php
class DB {
    protected static $connection;

    const DB_TYPE = "mysql";
    const DB_HOST = "localhost";
    const DB_NAME = "curd";
    const USER_NAME = "root";
    const USER_PASSWORD = "";

    public static function connect() {
        if (!self::$connection) {
            try {
                self::$connection = new PDO(
                    self::DB_TYPE . ":host=" . self::DB_HOST . ";dbname=" . self::DB_NAME,
                    self::USER_NAME,
                    self::USER_PASSWORD
                );
           }catch (PDOException $e) {
                die("Kết nối thất bại: " . $e->getMessage());
            }
        }
        return self::$connection;
    }
    public function execute($sql,$data=[]){
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);  

        $stmt->execute($data);
        $result =[];

        while ($row = $stmt->fetch()) {
            $result[] = $row;
        }
        return $result;
    }
}
?>
