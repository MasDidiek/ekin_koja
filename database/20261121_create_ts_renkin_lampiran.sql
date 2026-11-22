CREATE TABLE IF NOT EXISTS ts_renkin_lampiran (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pegawai BIGINT NOT NULL,
    tahun SMALLINT UNSIGNED NOT NULL,
    jenis VARCHAR(32) NOT NULL,
    isi TEXT NOT NULL,
    PRIMARY KEY (id),
    KEY idx_renkin_lampiran_pegawai_tahun (id_pegawai, tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
