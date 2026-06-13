<?php

/**
 * Test class to test rcube_message_part class
 *
 * @package Tests
 */
class Framework_MessagePart extends PHPUnit_Framework_TestCase
{

    /**
     * Class constructor
     */
    function test_class()
    {
        $object = new rcube_message_part;

        $this->assertInstanceOf('rcube_message_part', $object, "Class constructor");
    }

    function test_default_properties()
    {
        $part = new rcube_message_part;

        $this->assertSame('', $part->mime_id);
        $this->assertSame('text', $part->ctype_primary);
        $this->assertSame('plain', $part->ctype_secondary);
        $this->assertSame('text/plain', $part->mimetype);
        $this->assertSame('', $part->disposition);
        $this->assertSame('', $part->filename);
        $this->assertSame('8bit', $part->encoding);
        $this->assertSame('', $part->charset);
        $this->assertSame(0, $part->size);
        $this->assertSame(array(), $part->headers);
        $this->assertSame(array(), $part->d_parameters);
        $this->assertSame(array(), $part->ctype_parameters);
    }

    function test_set_properties()
    {
        $part = new rcube_message_part;
        $part->mime_id = '1.2';
        $part->ctype_primary = 'application';
        $part->ctype_secondary = 'pdf';
        $part->mimetype = 'application/pdf';
        $part->disposition = 'attachment';
        $part->filename = 'document.pdf';
        $part->encoding = 'base64';
        $part->charset = 'us-ascii';
        $part->size = 12345;

        $this->assertSame('1.2', $part->mime_id);
        $this->assertSame('application', $part->ctype_primary);
        $this->assertSame('pdf', $part->ctype_secondary);
        $this->assertSame('application/pdf', $part->mimetype);
        $this->assertSame('attachment', $part->disposition);
        $this->assertSame('document.pdf', $part->filename);
        $this->assertSame('base64', $part->encoding);
        $this->assertSame('us-ascii', $part->charset);
        $this->assertSame(12345, $part->size);
    }

    function test_clone_simple()
    {
        $part = new rcube_message_part;
        $part->mime_id = '1';
        $part->filename = 'test.txt';

        $clone = clone $part;

        $this->assertSame('1', $clone->mime_id);
        $this->assertSame('test.txt', $clone->filename);

        // Changing clone should not affect original
        $clone->filename = 'changed.txt';
        $this->assertSame('test.txt', $part->filename);
    }

    function test_clone_with_nested_parts()
    {
        $parent = new rcube_message_part;
        $parent->mime_id = '1';

        $child = new rcube_message_part;
        $child->mime_id = '1.1';
        $child->filename = 'child.txt';

        $parent->parts = array($child);

        $clone = clone $parent;

        // Child parts should be deep-cloned
        $this->assertNotSame($parent->parts[0], $clone->parts[0]);
        $this->assertSame('1.1', $clone->parts[0]->mime_id);

        // Changing cloned child should not affect original
        $clone->parts[0]->filename = 'modified.txt';
        $this->assertSame('child.txt', $parent->parts[0]->filename);
    }

    function test_headers_and_parameters()
    {
        $part = new rcube_message_part;
        $part->headers = array('content-disposition' => 'inline');
        $part->d_parameters = array('filename' => 'image.png');
        $part->ctype_parameters = array('charset' => 'utf-8', 'name' => 'image.png');

        $this->assertSame('inline', $part->headers['content-disposition']);
        $this->assertSame('image.png', $part->d_parameters['filename']);
        $this->assertSame('utf-8', $part->ctype_parameters['charset']);
    }
}
