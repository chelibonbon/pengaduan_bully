# TODO List for Adding New Menus Below Absensi Ekskul

## 1. Update headfoot.blade.php
- [x] Add two new submenu items under "Absensi Ekskul": "List Nilai" and "Absensi dan Jadwal"

## 2. Update routes/web.php
- [x] Add routes for absensi.nilai and absensi.jadwal

## 3. Update AbsensiController.php
- [x] Add listNilai() method to show nilai from absensi table
- [x] Add absensiJadwal() method to show joined absensi and jadwal tables

## 4. Create Views
- [x] Create resources/views/absensi/list_nilai.blade.php
- [x] Create resources/views/absensi/absensi_jadwal.blade.php

## 5. Test and Verify
- [x] Ensure menus appear correctly
- [x] Verify data display in new views
