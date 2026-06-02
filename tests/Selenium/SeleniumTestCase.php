<?php

namespace Tests\Selenium;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Tests\TestCase;

abstract class SeleniumTestCase extends TestCase
{
    /**
     * @var RemoteWebDriver|null
     */
    protected ?RemoteWebDriver $driver = null;

    /**
     * @var string
     */
    protected string $baseUrl;

    /**
     * Setup the Selenium Web Driver before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Retrieve config from env or phpunit.selenium.xml
        $serverUrl = env('SELENIUM_SERVER_URL', 'http://localhost:4444');
        $this->baseUrl = env('SELENIUM_BASE_URL', 'http://localhost:8000');

        $options = new ChromeOptions();
        
        // Add arguments to avoid chrome memory issues and sandbox errors in Docker/WSL
        $options->addArguments([
            '--no-sandbox',
            '--disable-dev-shm-usage',
            '--disable-gpu',
        ]);

        // Support Headless mode from env
        if (env('SELENIUM_HEADLESS', false)) {
            $options->addArguments(['--headless=new']);
        }

        $capabilities = DesiredCapabilities::chrome();
        $capabilities->setCapability(ChromeOptions::CAPABILITY, $options);

        try {
            $this->driver = RemoteWebDriver::create(
                $serverUrl, 
                $capabilities, 
                15000, // connection timeout in ms
                30000  // request timeout in ms
            );
        } catch (\Exception $e) {
            $this->markTestSkipped(
                "Selenium server is unreachable at '{$serverUrl}'.\n" .
                "Make sure Docker Selenium or ChromeDriver is running.\n" .
                "Error details: " . $e->getMessage()
            );
        }
    }

    /**
     * Clean up the Selenium Web Driver after each test.
     */
    protected function tearDown(): void
    {
        // Mengaktifkan kembali penutupan otomatis setelah pengujian selesai
        if ($this->driver) {
            $this->driver->quit();
        }

        parent::tearDown();
    }
}
