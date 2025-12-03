<?php

namespace App\Tests;

use App\SessionManager;
use PHPUnit\Framework\TestCase;

class SessionManagerTest extends TestCase
{
    private SessionManager $session;

    protected function setUp(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        $this->session = new SessionManager();
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function testStartBeginsSession(): void
    {
        $this->assertSame(PHP_SESSION_NONE, session_status());
        $this->session->start();
        $this->assertSame(PHP_SESSION_ACTIVE, session_status());
    }

    public function testSetAndGet(): void
    {
        $this->session->start();
        $this->session->set('name', 'Vale');
        $this->assertSame('Vale', $this->session->get('name'));
    }

    public function testGetWithDefaultValue(): void
    {
        $this->session->start();
        $this->assertSame('guest', $this->session->get('role', 'guest'));
    }

    public function testHasKey(): void
    {
        $this->session->start();
        $this->assertFalse($this->session->has('token'));
        $this->session->set('token', 'abc123');
        $this->assertTrue($this->session->has('token'));
    }

    public function testDestroyClearsEverything(): void
    {
        $this->session->start();
        $this->session->set('user_id', 777);
        $this->session->destroy();

        $this->assertSame(PHP_SESSION_NONE, session_status());
        $this->assertFalse($this->session->has('user_id'));
    }
}