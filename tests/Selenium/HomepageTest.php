<?php

namespace Tests\Selenium;

use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;

class HomepageTest extends SeleniumTestCase
{
    /**
     * Helper to write custom logs directly to the browser's IDE Terminal Log.
     */
    private function logConsole(string $source, string $message): void
    {
        if ($this->driver) {
            $this->driver->executeScript("logConsole(arguments[0], arguments[1]);", [$source, $message]);
        }
    }

    /**
     * FULL E2E CRUD & COMMENT AUTOMATION FLOW (SLOWED DOWN FOR REAL-TIME PRESENTATION)
     * 
     * Skenario ini mengotomasi 100% fitur antarmuka QA Console secara bersambung dalam satu sesi:
     * 1. Buka Halaman & Cek Judul
     * 2. Registrasi Akun Dummy Baru
     * 3. Validasi Form Post Kosong (422)
     * 4. Membuat Post Baru & Cek Rendering
     * 5. Mengedit Post (Update Inline) & Cek Rendering Baru
     * 6. Membuka Laci Komentar & Menulis Komentar Baru (Create Comment)
     * 7. Menghapus Komentar Baru (Delete Comment + Accept Browser Alert)
     * 8. Menghapus Post (Delete Post + Accept Browser Alert)
     * 9. Logout & Kembali ke Guest
     */
    public function test_complete_qa_automation_flow(): void
    {
        // =========================================================================
        // SKENARIO 1: MEMBUKA HOMEPAGE & VERIFIKASI ELEMENT
        // =========================================================================
        $this->driver->get($this->baseUrl . '/qa/api-client');
        $this->driver->manage()->window()->maximize(); // Maksimalkan jendela browser

        // Verifikasi Title Halaman
        $this->assertStringContainsString('QA Automation Console', $this->driver->getTitle());

        // Verifikasi Heading Utama
        $heading = $this->driver->findElement(WebDriverBy::xpath("//h1[contains(text(), 'INTEGRATIVE PROGRAMMING')]"));
        $this->assertTrue($heading->isDisplayed());

        // Verifikasi Status Sesi Awal adalah GUEST
        $sessionState = $this->driver->findElement(WebDriverBy::id('session-state'));
        $this->assertStringContainsString('STATUS: GUEST', strtoupper($sessionState->getText()));

        $this->logConsole("SYSTEM_INFO", "Skenario 1 Sukses: Berhasil membuka halaman QA Console. Menunggu 3 detik...");
        sleep(3); // Jeda agar terlihat jelas

        // =========================================================================
        // SKENARIO 2: REGISTRASI USER DUMMY SECARA OTOMATIS
        // =========================================================================
        // Buat Email Dummy Acak agar tidak bentrok
        $randomEmail = 'auto_tester_' . uniqid() . '@example.test';

        $this->driver->findElement(WebDriverBy::id('name'))->sendKeys('QA Auto Tester');
        sleep(1); 
        $this->driver->findElement(WebDriverBy::id('email'))->sendKeys($randomEmail);
        sleep(1); 
        $this->driver->findElement(WebDriverBy::id('password'))->sendKeys('password123');
        sleep(1);
        $this->driver->findElement(WebDriverBy::id('password-confirm'))->sendKeys('password123');
        sleep(1.5);

        // Klik Tombol Register
        $registerBtn = $this->driver->findElement(WebDriverBy::id('register-button'));
        $this->driver->executeScript("arguments[0].click();", [$registerBtn]);

        // Tunggu respons masuk dan status sesi berubah menjadi Logged In
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('session-state'),
                'LOGGED IN'
            )
        );

        // Assert Sesi Berubah ke nama User
        $sessionStateText = $this->driver->findElement(WebDriverBy::id('session-state'))->getText();
        $this->assertStringContainsString('QA AUTO TESTER', strtoupper($sessionStateText));

        $this->logConsole("SYSTEM_INFO", "Skenario 2 Sukses: Registrasi Berhasil, Token disimpan. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 2.5: UJI LOGOUT & LOGIN ULANG SISTEM
        // =========================================================================
        $this->logConsole("SYSTEM_INFO", "Skenario 2.5: Menguji logout & login ulang...");
        
        // Klik Logout terlebih dahulu untuk menghancurkan sesi registrasi
        $logoutBtn = $this->driver->findElement(WebDriverBy::id('logout-button'));
        $this->driver->executeScript("arguments[0].click();", [$logoutBtn]);

        // Tunggu status sesi kembali menjadi Guest
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('session-state'),
                'STATUS: GUEST'
            )
        );
        sleep(1.5);

        // Klik tab "Login Sistem"
        $tabLogin = $this->driver->findElement(WebDriverBy::id('tab-login'));
        $this->driver->executeScript("arguments[0].click();", [$tabLogin]);
        sleep(1.5);

        // Isi form login dengan kredensial dummy yang baru dibuat tadi
        $this->driver->findElement(WebDriverBy::id('login-email'))->sendKeys($randomEmail);
        sleep(1);
        $this->driver->findElement(WebDriverBy::id('login-password'))->sendKeys('password123');
        sleep(1.5);

        // Klik tombol Login
        $loginBtn = $this->driver->findElement(WebDriverBy::id('login-button'));
        $this->driver->executeScript("arguments[0].click();", [$loginBtn]);

        // Tunggu status sesi berubah menjadi Logged In kembali
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('session-state'),
                'LOGGED IN'
            )
        );

        // Assert Sesi Berubah ke nama User kembali
        $sessionStateText = $this->driver->findElement(WebDriverBy::id('session-state'))->getText();
        $this->assertStringContainsString('QA AUTO TESTER', strtoupper($sessionStateText));

        $this->logConsole("SYSTEM_INFO", "Skenario 2.5 Sukses: Logout & Login Ulang Berhasil. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 3: UJI VALIDASI INPUT POSTINGAN (KOSONG)
        // =========================================================================
        // Bersihkan terminal log
        $clearBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(text(), 'Clear Log')]"));
        $this->driver->executeScript("arguments[0].click();", [$clearBtn]);
        sleep(1);

        // Klik Posting Artikel tanpa mengisi Form (JS clicker)
        $createPostBtn = $this->driver->findElement(WebDriverBy::id('create-post-button'));
        $this->driver->executeScript("arguments[0].click();", [$createPostBtn]);

        // Tunggu respons validasi error (422) masuk
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'SYSTEM_ERROR'
            )
        );

        // Assert terminal menampilkan pesan error
        $responseOutput = $this->driver->findElement(WebDriverBy::id('response-output'))->getText();
        $this->assertStringContainsString('SYSTEM_ERROR', $responseOutput);

        // Klik button "MENGERTI" pada custom alert modal untuk menutupnya
        $confirmOkBtn = $this->driver->findElement(WebDriverBy::id('btn-confirm-ok'));
        $this->driver->executeScript("arguments[0].click();", [$confirmOkBtn]);
        sleep(1.5); // Berikan jeda waktu agar transisi modal tertutup sempurna

        $this->logConsole("SYSTEM_INFO", "Skenario 3 Sukses: Validasi error 422 berhasil terekam dan alert ditutup. Menunggu 1 detik...");
        sleep(1);

        // =========================================================================
        // SKENARIO 4: MEMBUAT POSTINGAN ARTIKEL BARU
        // =========================================================================
        $postTitle = 'Artikel Eksklusif dari E2E Selenium';
        $postBody = 'Konten ini di-generate secara otomatis oleh robot penguji Selenium WebDriver.';

        // Ketik Judul
        $this->driver->findElement(WebDriverBy::id('post-title'))->sendKeys($postTitle);
        sleep(1);
        
        // Ketik Konten
        $this->driver->findElement(WebDriverBy::id('post-body'))->sendKeys($postBody);
        sleep(1.5);

        // Posting artikel (JS clicker)
        $createPostBtn = $this->driver->findElement(WebDriverBy::id('create-post-button'));
        $this->driver->executeScript("arguments[0].click();", [$createPostBtn]);

        // Tunggu respons sukses (201 Created)
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'API_RESPONSE'
            )
        );

        // Tunggu artikel ter-render di daftar sebelah kanan
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('posts-container'),
                $postTitle
            )
        );

        // Assert postingan berhasil masuk ke DOM container
        $postsContainerText = $this->driver->findElement(WebDriverBy::id('posts-container'))->getText();
        $this->assertStringContainsString($postTitle, $postsContainerText);

        $this->logConsole("SYSTEM_INFO", "Skenario 4 Sukses: Artikel sukses terbit dan ter-render di Feed. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 5: MENGEDIT POST (UPDATE INLINE)
        // =========================================================================
        // Klik tombol Edit
        $editBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(text(), 'Edit')]"));
        $this->driver->executeScript("arguments[0].click();", [$editBtn]);
        sleep(1.5);

        // Cari input edit title dan body (sistem akan mencari input yang terlihat)
        $editTitleInput = $this->driver->findElement(WebDriverBy::xpath("//input[contains(@id, 'edit-title')]"));
        $editBodyInput = $this->driver->findElement(WebDriverBy::xpath("//textarea[contains(@id, 'edit-body')]"));

        // Kosongkan dan ketik teks baru
        $editTitleInput->clear();
        $editTitleInput->sendKeys("Artikel Selenium (EDITED)");
        sleep(1);
        $editBodyInput->clear();
        $editBodyInput->sendKeys("Konten artikel ini telah diubah secara otomatis oleh robot Selenium.");
        sleep(1.5);

        // Klik Simpan
        $saveBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(text(), 'Simpan')]"));
        $this->driver->executeScript("arguments[0].click();", [$saveBtn]);

        // Tunggu status sukses terbit di terminal log
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'SYSTEM_SUCCESS'
            )
        );

        // Assert perubahan judul ter-render di kartu
        $postsContainerText = $this->driver->findElement(WebDriverBy::id('posts-container'))->getText();
        $this->assertStringContainsString("Artikel Selenium (EDITED)", $postsContainerText);

        $this->logConsole("SYSTEM_INFO", "Skenario 5 Sukses: Artikel berhasil diedit secara inline. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 6: MEMBUKA LACI KOMENTAR & MENULIS KOMENTAR BARU
        // =========================================================================
        // Klik tombol Komentar
        $commentToggleBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(@id, 'comments-toggle-btn')]"));
        $this->driver->executeScript("arguments[0].click();", [$commentToggleBtn]);
        sleep(1.5);

        // Cari input komentar
        $commentInput = $this->driver->findElement(WebDriverBy::xpath("//input[contains(@id, 'comment-body')]"));
        $commentInput->sendKeys("Komentar otomatis oleh robot Selenium.");
        sleep(1.5);

        // Klik tombol Kirim Komentar
        $commentSubmitBtn = $this->driver->findElement(WebDriverBy::xpath("//form[contains(@onsubmit, 'handleAddComment')]//button[contains(text(), 'Kirim')]"));
        $this->driver->executeScript("arguments[0].click();", [$commentSubmitBtn]);

        // Tunggu respons sukses (201 Created) masuk ke terminal
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'create_comment'
            )
        );

        // Tunggu komentar ter-render di laci komentar
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::xpath("//div[contains(@id, 'comments-list')]"),
                'Komentar otomatis oleh robot Selenium.'
            )
        );

        $this->logConsole("SYSTEM_INFO", "Skenario 6 Sukses: Komentar baru berhasil ditambahkan secara asinkron. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 7: MENGHAPUS KOMENTAR BARU (DELETE COMMENT + CUSTOM MODAL CONFIRM)
        // =========================================================================
        // Klik tombol Hapus Komentar (🗑️)
        $deleteCommentBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(@class, 'comment-item-delete')]"));
        $this->driver->executeScript("arguments[0].click();", [$deleteCommentBtn]);
        sleep(1.5);

        // Klik tombol Konfirmasi Hapus Kustom (#btn-confirm-ok)
        $confirmOkBtn = $this->driver->findElement(WebDriverBy::id('btn-confirm-ok'));
        $this->driver->executeScript("arguments[0].click();", [$confirmOkBtn]);

        // Tunggu hingga status delete_comment sukses di terminal log
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'delete_comment'
            )
        );

        // Tunggu laci kembali menampilkan status kosong
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::xpath("//div[contains(@id, 'comments-list')]"),
                'Belum ada komentar.'
            )
        );

        $this->logConsole("SYSTEM_INFO", "Skenario 7 Sukses: Komentar sukses dihapus, Alert disetujui. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 8: MENGHAPUS POST ARTIKEL (DELETE POST + CUSTOM MODAL CONFIRM)
        // =========================================================================
        // Klik tombol Hapus Post
        $deletePostBtn = $this->driver->findElement(WebDriverBy::xpath("//button[contains(@class, 'post-card-delete')]"));
        $this->driver->executeScript("arguments[0].click();", [$deletePostBtn]);
        sleep(1.5);

        // Klik tombol Konfirmasi Hapus Kustom (#btn-confirm-ok)
        $confirmOkBtn = $this->driver->findElement(WebDriverBy::id('btn-confirm-ok'));
        $this->driver->executeScript("arguments[0].click();", [$confirmOkBtn]);

        // Tunggu respons sukses (200 OK) masuk ke terminal
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('response-output'),
                'Post berhasil dihapus'
            )
        );

        // Jeda 2 detik agar asinkron loadPosts() selesai merender ulang feed
        sleep(2);

        // Assert postingan berhasil terhapus dari DOM container (kebal terhadap data artikel lama lain)
        $postsContainerText = $this->driver->findElement(WebDriverBy::id('posts-container'))->getText();
        $this->assertStringNotContainsString("Artikel Selenium (EDITED)", $postsContainerText);

        $this->logConsole("SYSTEM_INFO", "Skenario 8 Sukses: Post sukses dihapus, DOM diperbarui. Menunggu 3 detik...");
        sleep(3);

        // =========================================================================
        // SKENARIO 9: LOGOUT DARI SESI UTAMA
        // =========================================================================
        // Hancurkan sesi
        $logoutBtn = $this->driver->findElement(WebDriverBy::id('logout-button'));
        $this->driver->executeScript("arguments[0].click();", [$logoutBtn]);

        // Tunggu status sesi kembali menjadi Guest
        $this->driver->wait(10, 500)->until(
            WebDriverExpectedCondition::textToBePresentInElement(
                WebDriverBy::id('session-state'),
                'STATUS: GUEST'
            )
        );

        // Assert respons logout terekam di terminal
        $responseOutput = $this->driver->findElement(WebDriverBy::id('response-output'))->getText();
        $this->assertStringContainsString('Logout berhasil', $responseOutput);

        $this->logConsole("SYSTEM_INFO", "Skenario 9 Sukses: Logout berhasil dan Sesi dihancurkan.");
        sleep(1.5);

        // =========================================================================
        // SKENARIO AKHIR: GANTI FOKUS KE TERMINAL & DETIK DETIK COUNTDOWN PENUTUPAN
        // =========================================================================
        // Scroll halaman fokus penuh kembali ke Terminal Log (#response-output)
        $this->driver->executeScript("document.getElementById('response-output').scrollIntoView({ behavior: 'smooth', block: 'center' });");
        sleep(2); // Menunggu transisi scrolling selesai

        $this->logConsole("SYSTEM_INFO", "=== PENGUJIAN OTOMATIS SELESAI DENGAN SUKSES ===");
        
        for ($i = 5; $i >= 1; $i--) {
            $this->logConsole("SYSTEM_INFO", "Testing selesai, menutup browser dalam " . $i . " detik...");
            sleep(1);
        }
        
        $this->logConsole("SYSTEM_INFO", "Menutup browser pengujian...");
    }
}
