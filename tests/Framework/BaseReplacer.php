<?php

/**
 * Test class to test rcube_base_replacer class
 *
 * @package Tests
 */
class Framework_BaseReplacer extends PHPUnit_Framework_TestCase
{

    /**
     * Class constructor
     */
    function test_class()
    {
        $object = new rcube_base_replacer('test');

        $this->assertInstanceOf('rcube_base_replacer', $object, "Class constructor");
    }

    /**
     * Test replace()
     */
    function test_replace()
    {
        $base = 'http://thisshouldntbetheurl.bob.com/';
        $html = '<A href=http://shouldbethislink.com>Test URL</A>';

        $replacer = new rcube_base_replacer($base);
        $response = $replacer->replace($html);

        $this->assertSame('<A href="http://shouldbethislink.com">Test URL</A>', $response);
    }

    /**
     * Test absolute_url() with already absolute URL
     */
    function test_absolute_url_already_absolute()
    {
        $result = rcube_base_replacer::absolute_url('http://example.com/page', 'http://base.com/');
        $this->assertSame('http://example.com/page', $result);
    }

    function test_absolute_url_https()
    {
        $result = rcube_base_replacer::absolute_url('https://secure.example.com/', 'http://base.com/');
        $this->assertSame('https://secure.example.com/', $result);
    }

    function test_absolute_url_ftp()
    {
        $result = rcube_base_replacer::absolute_url('ftp://files.example.com/pub', 'http://base.com/');
        $this->assertSame('ftp://files.example.com/pub', $result);
    }

    /**
     * Test absolute_url() with content-id scheme
     */
    function test_absolute_url_cid()
    {
        $result = rcube_base_replacer::absolute_url('cid:part123@example.com', 'http://base.com/');
        $this->assertSame('cid:part123@example.com', $result);
    }

    /**
     * Test absolute_url() with absolute path (starts with /)
     */
    function test_absolute_url_absolute_path()
    {
        $result = rcube_base_replacer::absolute_url('/images/logo.png', 'http://example.com/mail/inbox');
        $this->assertSame('http://example.com/images/logo.png', $result);
    }

    /**
     * Test absolute_url() with relative path
     */
    function test_absolute_url_relative_path()
    {
        $result = rcube_base_replacer::absolute_url('style.css', 'http://example.com/mail/');
        $this->assertSame('http://example.com/mail/style.css', $result);
    }

    /**
     * Test absolute_url() with ./ prefix
     */
    function test_absolute_url_dot_slash()
    {
        $result = rcube_base_replacer::absolute_url('./image.jpg', 'http://example.com/pages/');
        $this->assertSame('http://example.com/pages/image.jpg', $result);
    }

    /**
     * Test absolute_url() with ../ parent traversal
     */
    function test_absolute_url_parent_traversal()
    {
        $result = rcube_base_replacer::absolute_url('../shared/file.js', 'http://example.com/app/views/');
        $this->assertSame('http://example.com/app/shared/file.js', $result);
    }

    function test_absolute_url_double_parent_traversal()
    {
        $result = rcube_base_replacer::absolute_url('../../root.css', 'http://example.com/a/b/c/');
        $this->assertSame('http://example.com/a/root.css', $result);
    }

    /**
     * Test replace() with relative src attribute
     */
    function test_replace_relative_src()
    {
        $base = 'http://example.com/newsletter/';
        $html = '<img src="images/banner.png">';

        $replacer = new rcube_base_replacer($base);
        $result = $replacer->replace($html);

        $this->assertSame('<img src="http://example.com/newsletter/images/banner.png">', $result);
    }

    /**
     * Test replace() with absolute path in href
     */
    function test_replace_absolute_path_href()
    {
        $base = 'http://example.com/mail/';
        $html = '<a href="/login">Login</a>';

        $replacer = new rcube_base_replacer($base);
        $result = $replacer->replace($html);

        $this->assertSame('<a href="http://example.com/login">Login</a>', $result);
    }

    /**
     * Test replace() with background attribute
     */
    function test_replace_background()
    {
        $base = 'http://example.com/templates/';
        $html = '<td background="bg.gif">content</td>';

        $replacer = new rcube_base_replacer($base);
        $result = $replacer->replace($html);

        $this->assertSame('<td background="http://example.com/templates/bg.gif">content</td>', $result);
    }

    /**
     * Test replace() preserves already-absolute URLs
     */
    function test_replace_preserves_absolute_url()
    {
        $base = 'http://example.com/mail/';
        $html = '<img src="http://cdn.example.com/logo.png">';

        $replacer = new rcube_base_replacer($base);
        $result = $replacer->replace($html);

        $this->assertSame('<img src="http://cdn.example.com/logo.png">', $result);
    }
}
