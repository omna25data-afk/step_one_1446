<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notary;
use Illuminate\Support\Facades\DB;

class NotarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // مسار ملف CSV
        $csvPath = database_path('../notaries بيانات الأمناء الشرعيين/notaries - notaries (2).csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error("ملف CSV غير موجود في المسار: " . $csvPath);
            return;
        }

        // قراءة ملف CSV
        $csvFile = fopen($csvPath, 'r');
        
        // تخطي السطر الأول (العناوين)
        $headers = fgetcsv($csvFile);
        
        $notariesCount = 0;
        $errors = [];
        
        while (($row = fgetcsv($csvFile)) !== false) {
            try {
                // تنظيف البيانات والتحقق منها
                $rowData = $this->cleanRowData($row);
                
                // التحقق من وجود رقم الهوية
                if (empty($rowData[9])) {
                    $errors[] = "تم تخطي صف بدون رقم هوية: " . implode(', ', $row);
                    continue;
                }

                // تنسيق التواريخ مع التحقق من وجود الفهرس
                $birthDate = $this->formatDate($rowData[7] ?? null);
                $idIssueDate = $this->formatDate($rowData[10] ?? null);
                $decisionDate = $this->formatDate($rowData[20] ?? null);
                $licenseDate = $this->formatDate($rowData[22] ?? null);
                $licenseExpiryDate = $this->formatDate($rowData[23] ?? null);
                $electronicCardIssueDate = $this->formatDate($rowData[25] ?? null);
                $electronicCardExpiryDate = $this->formatDate($rowData[26] ?? null);

                Notary::create([
                    'first_name' => $rowData[1] ?? '',           // الاسم الأول
                    'second_name' => $rowData[2] ?? '',          // الإسم الثاني
                    'third_name' => $rowData[3] ?? '',           // الإسم الثالث
                    'fourth_name' => !empty($rowData[4]) ? $rowData[4] : null, // الإسم الرابع
                    'family_name' => $rowData[5] ?? '',          // اللقب
                    'birth_place' => $rowData[6] ?? '',          // محل الميلاد
                    'birth_date' => $birthDate,                  // تاريخ الميلاد
                    'id_type' => $rowData[8] ?? 'شخصية',         // نوع الهوية
                    'id_number' => $rowData[9] ?? '',            // رقم الهوية
                    'id_issue_date' => $idIssueDate,             // تاريخ الإصدار
                    'id_issue_place' => $rowData[11] ?? '',      // جهة الإصدار
                    'job' => $rowData[12] ?? '',                 // العمل
                    'workplace' => $rowData[13] ?? '',           // جهة العمل
                    'qualification' => $rowData[14] ?? '',       // المؤهل
                    'address' => $rowData[15] ?? '',             // العنوان
                    'villages_coverage' => $rowData[16] ?? '',   // قرى مناطق الإختصاص
                    'districts_coverage' => $rowData[17] ?? '',  // عزلة مناطق الإختصاص
                    'phone_number' => !empty($rowData[18]) ? $rowData[18] : null, // رقم التلفون
                    'ministerial_decision_number' => intval($rowData[19] ?? 0), // رقم القرار الوزاري
                    'decision_date' => $decisionDate,            // تاريخ القرار
                    'license_card_number' => !empty($rowData[21]) && $rowData[21] !== '0' ? intval($rowData[21]) : null, // رقم بطاقة الترخيص
                    'license_date' => $licenseDate,              // تاريخ الترخيص
                    'license_expiry_date' => $licenseExpiryDate, // تاريخ إنتهاء أول ترخيص
                    'electronic_card_number' => !empty($rowData[24]) && $rowData[24] !== '0' ? intval($rowData[24]) : null, // رقم البطاقة الإلكترونية
                    'electronic_card_issue_date' => $electronicCardIssueDate,   // تاريخ إصدار البطاقة
                    'electronic_card_expiry_date' => $electronicCardExpiryDate, // تاريخ إنتهاء أول بطاقة
                ]);

                $notariesCount++;
                
            } catch (\Exception $e) {
                $errors[] = "خطأ في الصف " . ($notariesCount + 1) . ": " . $e->getMessage();
                continue;
            }
        }
        
        fclose($csvFile);
        
        $this->command->info("تم استيراد {$notariesCount} أمين بنجاح!");
        
        if (!empty($errors)) {
            $this->command->warn("حدثت بعض الأخطاء:");
            foreach ($errors as $error) {
                $this->command->line("  - " . $error);
            }
        }
    }

    /**
     * تنظيف بيانات الصف
     */
    private function cleanRowData($row)
    {
        $cleanedRow = [];
        foreach ($row as $value) {
            $cleanedRow[] = trim($value ?? '');
        }
        return $cleanedRow;
    }

    /**
     * تنسيق التاريخ
     */
    private function formatDate($dateString)
    {
        if (empty($dateString) || $dateString === '1900/01/10' || $dateString === '00/01/1900') {
            return null;
        }

        // محاولة تحليل التاريخ بتنسيق Y/m/d
        $date = \DateTime::createFromFormat('Y/m/d', $dateString);
        if ($date) {
            return $date->format('Y-m-d');
        }

        // محاولة تحليل التاريخ بتنسيق d/m/Y
        $date = \DateTime::createFromFormat('d/m/Y', $dateString);
        if ($date) {
            return $date->format('Y-m-d');
        }

        return null;
    }
}
