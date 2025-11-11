<?php 

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class Mahasiswa extends Database {

    // Method untuk input data mahasiswa
    public function inputMahasiswa($data){
        // Mengambil data dari parameter $data
        $nama     = $data['nama'];
        $kampus   = $data['kampus'];
        $gendre   = $data['gendre'];
        $alamat   = $data['alamat'];
        $email    = $data['email'];
        $telp     = $data['telp'];
        // Menyiapkan query SQL untuk insert data menggunakan prepared statement
        $query = "INSERT INTO tb_band (nama_band, kampus, gendre, alamat_kampus, email, telp) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        // Mengecek apakah statement berhasil disiapkan
        if(!$stmt){
            return false;
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("ssssss", $nama, $kampus, $gendre, $alamat, $email, $telp);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }

    // Method untuk mengambil semua data mahasiswa
    public function getAllMahasiswa(){
        // Menyiapkan query SQL untuk mengambil data mahasiswa beserta prodi dan provinsi
        $query = "SELECT id_band, nama_band, nama_kampus, nama_gendre, alamat_kampus, email, telp 
                  FROM tb_band
                  JOIN tb_kampus ON tb_band.kampus = tb_kampus.id_kampus
                  JOIN tb_gendreband ON tb_band.gendre = tb_gendreband.id_gendre";
        $result = $this->conn->query($query);
        // Menyiapkan array kosong untuk menyimpan data mahasiswa
        $mahasiswa = [];
        // Mengecek apakah ada data yang ditemukan
        if($result->num_rows > 0){
            // Mengambil setiap baris data dan memasukkannya ke dalam array
            while($row = $result->fetch_assoc()) {
                $mahasiswa[] = [
                    'id' => $row['id_band'],
                    'nama' => $row['nama_band'],
                    'kampus' => $row['nama_kampus'],
                    'gendre' => $row['nama_gendre'],
                    'alamat' => $row['alamat_kampus'],
                    'email' => $row['email'],
                    'telp' => $row['telp']
                ];
            }
        }
        // Mengembalikan array data mahasiswa
        return $mahasiswa;
    }

    // Method untuk mengambil data mahasiswa berdasarkan ID
    public function getUpdateMahasiswa($id){
        // Menyiapkan query SQL untuk mengambil data mahasiswa berdasarkan ID menggunakan prepared statement
        $query = "SELECT * FROM tb_band WHERE id_band = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = false;
        if($result->num_rows > 0){
            // Mengambil data mahasiswa  
            $row = $result->fetch_assoc();
            // Menyimpan data dalam array
            $data = [
                    'id' => $row['id_band'],
                    'nama' => $row['nama_band'],
                    'kampus' => $row['kampus'],
                    'gendre' => $row['gendre'],
                    'alamat' => $row['alamat_kampus'],
                    'email' => $row['email'],
                    'telp' => $row['telp']
            ];
        }
        $stmt->close();
        // Mengembalikan data mahasiswa
        return $data;
    }

    // Method untuk mengedit data mahasiswa
    public function editMahasiswa($data){
        // Mengambil data dari parameter $data
        $id       = $data['id'];
        $nama     = $data['nama'];
        $kampus   = $data['kampus'];
        $gendre   = $data['gendre'];
        $alamat   = $data['alamat'];
        $email    = $data['email'];
        $telp     = $data['telp'];
        // Menyiapkan query SQL untuk update data menggunakan prepared statement
        $query = "UPDATE tb_band SET nama_band = ?, kampus = ?, gendre = ?, alamat_kampus = ?, email = ?, telp = ? WHERE id_band = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("ssssssi", $nama, $kampus, $gendre, $alamat, $email, $telp, $id);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }

    // Method untuk menghapus data mahasiswa
    public function deleteMahasiswa($id){
        // Menyiapkan query SQL untuk delete data menggunakan prepared statement
        $query = "DELETE FROM tb_band WHERE id_band = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        // Mengembalikan hasil eksekusi query
        return $result;
    }

    // Method untuk mencari data mahasiswa berdasarkan kata kunci
    public function searchMahasiswa($kataKunci){
        // Menyiapkan LIKE query untuk pencarian
        $likeQuery = "%".$kataKunci."%";
        // Menyiapkan query SQL untuk pencarian data mahasiswa menggunakan prepared statement
        $query = "SELECT id_band, nama_band, nama_kampus, nama_gendre, alamat_kampus, email, telp 
                  FROM tb_band
                  JOIN tb_gendreband ON gendre = id_gendre
                  JOIN tb_kampus ON kampus = id_kampus
                  WHERE email LIKE ? OR nama_band LIKE ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            // Mengembalikan array kosong jika statement gagal disiapkan
            return [];
        }
        // Memasukkan parameter ke statement
        $stmt->bind_param("ss", $likeQuery, $likeQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        // Menyiapkan array kosong untuk menyimpan data mahasiswa
        $mahasiswa = [];
        if($result->num_rows > 0){
            // Mengambil setiap baris data dan memasukkannya ke dalam array
            while($row = $result->fetch_assoc()) {
                // Menyimpan data mahasiswa dalam array
                $mahasiswa[] = [
                    'id' => $row['id_band'],
                    'nama' => $row['nama_band'],
                    'kampus' => $row['nama_kampus'],
                    'gendre' => $row['nama_gendre'],
                    'alamat' => $row['alamat_kampus'],
                    'email' => $row['email'],
                    'telp' => $row['telp']
                ];
            }
        }
        $stmt->close();
        // Mengembalikan array data mahasiswa yang ditemukan
        return $mahasiswa;
    }

}

?>