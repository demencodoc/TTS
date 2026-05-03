<?php


interface CoTheTanCong {
    public function tanCong(): string;
}


trait HoiPhuc {
    public function tuLuyen(): void {
        echo "--- Đang hấp thụ linh khí để hồi phục... ---\n";
    }
}


abstract class NhanVat implements CoTheTanCong {
    use HoiPhuc; 

    public function __construct(
        protected string $ten,
        protected int $capDo
    ) {}

    // Phương thức chung
    public function thongTin(): string {
        return sprintf(
            "[%s] %s - Cấp: %d",
            static::class, 
            $this->capDo
        );
    }
}


class KiemTu extends NhanVat {
    
    public function __construct(
        string $ten,
        int $capDo,
        private string $kiemTen
    ) {
        parent::__construct($ten, $capDo);
    }

    public function tanCong(): string {
        return "vung {$this->kiemTen} chém ra một luồng kiếm khí!";
    }
}

class PhapSu extends NhanVat {
    public function tanCong(): string {
        return "triệu hồi thiên lôi giáng xuống đầu kẻ thù!";
    }
}



$danhSach = [
    new KiemTu("Hàn Lập", 99, "Thanh Trúc Phong Vân Kiếm"),
    new PhapSu("Lệ Phi Vũ", 80)
];

foreach ($danhSach as $nv) {
    echo $nv->thongTin() . "\n";
    echo "Hành động: " . $nv->tanCong() . "\n";
    $nv->tuLuyen();
    echo "------------------------------------------\n";
}