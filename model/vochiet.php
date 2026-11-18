<?php
class VOCHIET {
    private function taobangneuchuaco($dbcon) {
        if ($dbcon->inTransaction()) {
            return;
        }
        $sql = "CREATE TABLE IF NOT EXISTS vochiet (
            id INT AUTO_INCREMENT PRIMARY KEY,
            dungtich DECIMAL(5,1) NOT NULL UNIQUE,
            tenvo VARCHAR(100) NOT NULL,
            soluongton INT NOT NULL DEFAULT 0,
            giavon DECIMAL(12,0) NOT NULL DEFAULT 0,
            ghichu VARCHAR(255) NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        $dbcon->exec($sql);

        $c = $dbcon->query("SELECT COUNT(*) FROM vochiet")->fetchColumn();
        if ((int)$c === 0) {
            $dbcon->exec("INSERT INTO vochiet (dungtich, tenvo, soluongton, giavon, ghichu) VALUES
                (2.0, 'Vỏ chiết thủy tinh 2ml nắp đen', 150, 3000, 'Ống xịt tia mịn'),
                (5.0, 'Vỏ chiết thủy tinh 5ml nắp vàng', 120, 5000, 'Lọ vuông cao cấp'),
                (10.0, 'Vỏ chiết thủy tinh 10ml nắp bạc', 100, 7000, 'Lọ tròn thân dày'),
                (20.0, 'Vỏ chiết thủy tinh 20ml nắp đen mạ vàng', 80, 10000, 'Chai chiết xịt luxury');");
        } else {
            $c20 = $dbcon->query("SELECT COUNT(*) FROM vochiet WHERE dungtich = 20.0")->fetchColumn();
            if ((int)$c20 === 0) {
                $dbcon->exec("INSERT INTO vochiet (dungtich, tenvo, soluongton, giavon, ghichu) VALUES
                    (20.0, 'Vỏ chiết thủy tinh 20ml nắp đen mạ vàng', 80, 10000, 'Chai chiết xịt luxury');");
            }
        }
    }

    public function laygiavonvochiet() {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare("SELECT dungtich, giavon, soluongton FROM vochiet");
        $cmd->execute();
        $res = [];
        while ($r = $cmd->fetch(PDO::FETCH_ASSOC)) {
            $res[(string)(float)$r["dungtich"]] = (float)$r["giavon"];
        }
        return $res;
    }

    public function laydanhsach() {
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare("SELECT * FROM vochiet ORDER BY dungtich ASC");
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function nhapthem($dungtich, $soluong) {
        $soluong = (int)$soluong;
        if ($soluong <= 0) return false;
        $dbcon = DATABASE::connect();
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare("UPDATE vochiet SET soluongton = soluongton + :sl WHERE dungtich = :dt");
        $cmd->bindValue(":sl", $soluong, PDO::PARAM_INT);
        $cmd->bindValue(":dt", (float)$dungtich);
        return $cmd->execute();
    }

    public function trusoluong($dbcon, $dungtich, $soluong) {
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare("UPDATE vochiet SET soluongton = GREATEST(0, soluongton - :sl) WHERE dungtich = :dt");
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":dt", (float)$dungtich);
        return $cmd->execute();
    }

    public function trusoluongchat($dbcon, $dungtich, $soluong) {
        $cmd = $dbcon->prepare("UPDATE vochiet SET soluongton = soluongton - :sl WHERE dungtich = :dt AND soluongton >= :sl2");
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":sl2", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":dt", (float)$dungtich);
        $cmd->execute();
        if ($cmd->rowCount() === 0) {
            $dtStr = rtrim(rtrim(number_format((float)$dungtich, 1, ".", ""), "0"), ".");
            throw new Exception("Kho vỏ chai chiết " . $dtStr . "ml không đủ số lượng.");
        }
        return true;
    }

    public function hoansoluong($dbcon, $dungtich, $soluong) {
        $this->taobangneuchuaco($dbcon);
        $cmd = $dbcon->prepare("UPDATE vochiet SET soluongton = soluongton + :sl WHERE dungtich = :dt");
        $cmd->bindValue(":sl", (int)$soluong, PDO::PARAM_INT);
        $cmd->bindValue(":dt", (float)$dungtich);
        return $cmd->execute();
    }
}
?>

