<?php

/**
 * Test class to test rcube_message_header class
 *
 * @package Tests
 */
class Framework_MessageHeader extends PHPUnit_Framework_TestCase
{

    /**
     * Class constructor
     */
    function test_class()
    {
        $object = new rcube_message_header;

        $this->assertInstanceOf('rcube_message_header', $object, "Class constructor");
    }

    function test_set_known_header()
    {
        $header = new rcube_message_header;
        $header->set('subject', 'Test Subject');

        $this->assertSame('Test Subject', $header->subject);
    }

    function test_set_from_header()
    {
        $header = new rcube_message_header;
        $header->set('from', 'user@example.com');

        $this->assertSame('user@example.com', $header->from);
    }

    function test_set_to_header()
    {
        $header = new rcube_message_header;
        $header->set('to', 'recipient@example.com');

        $this->assertSame('recipient@example.com', $header->to);
    }

    function test_set_cc_header()
    {
        $header = new rcube_message_header;
        $header->set('cc', 'cc@example.com');

        $this->assertSame('cc@example.com', $header->cc);
    }

    function test_set_reply_to_header()
    {
        $header = new rcube_message_header;
        $header->set('reply-to', 'reply@example.com');

        $this->assertSame('reply@example.com', $header->replyto);
    }

    function test_set_message_id()
    {
        $header = new rcube_message_header;
        $header->set('message-id', '<abc@example.com>');

        $this->assertSame('<abc@example.com>', $header->messageID);
    }

    function test_set_content_type()
    {
        $header = new rcube_message_header;
        $header->set('content-type', 'text/html');

        $this->assertSame('text/html', $header->ctype);
    }

    function test_set_encoding()
    {
        $header = new rcube_message_header;
        $header->set('content-transfer-encoding', 'base64');

        $this->assertSame('base64', $header->encoding);
    }

    function test_set_in_reply_to()
    {
        $header = new rcube_message_header;
        $header->set('in-reply-to', '<parent@example.com>');

        $this->assertSame('<parent@example.com>', $header->in_reply_to);
    }

    function test_set_priority()
    {
        $header = new rcube_message_header;
        $header->set('x-priority', '1');

        $this->assertSame('1', $header->priority);
    }

    function test_set_mdn_to_disposition_notification()
    {
        $header = new rcube_message_header;
        $header->set('disposition-notification-to', 'read@example.com');

        $this->assertSame('read@example.com', $header->mdn_to);
    }

    function test_set_custom_header()
    {
        $header = new rcube_message_header;
        $header->set('x-custom-header', 'custom-value');

        $this->assertSame('custom-value', $header->others['x-custom-header']);
    }

    function test_get_known_header_no_decode()
    {
        $header = new rcube_message_header;
        $header->subject = 'Plain Subject';

        $result = $header->get('Subject', false);
        $this->assertSame('Plain Subject', $result);
    }

    function test_get_custom_header_no_decode()
    {
        $header = new rcube_message_header;
        $header->others['x-mailer'] = 'TestMailer';

        $result = $header->get('X-Mailer', false);
        $this->assertSame('TestMailer', $result);
    }

    function test_get_is_case_insensitive()
    {
        $header = new rcube_message_header;
        $header->set('From', 'user@example.com');

        $result = $header->get('FROM', false);
        $this->assertSame('user@example.com', $result);
    }

    function test_from_array()
    {
        $data = array(
            'subject' => 'Array Subject',
            'from'    => 'sender@example.com',
            'to'      => 'recipient@example.com',
            'date'    => 'Mon, 1 Jan 2024 00:00:00 +0000',
            'x-custom' => 'custom-val',
        );

        $header = rcube_message_header::from_array($data);

        $this->assertInstanceOf('rcube_message_header', $header);
        $this->assertSame('Array Subject', $header->subject);
        $this->assertSame('sender@example.com', $header->from);
        $this->assertSame('recipient@example.com', $header->to);
        $this->assertSame('Mon, 1 Jan 2024 00:00:00 +0000', $header->date);
        $this->assertSame('custom-val', $header->others['x-custom']);
    }

    function test_from_array_empty()
    {
        $header = rcube_message_header::from_array(array());

        $this->assertInstanceOf('rcube_message_header', $header);
        $this->assertNull($header->subject);
    }

    function test_flags_default_empty()
    {
        $header = new rcube_message_header;

        $this->assertSame(array(), $header->flags);
    }

    function test_others_default_empty()
    {
        $header = new rcube_message_header;

        $this->assertSame(array(), $header->others);
    }
}


/**
 * Test class to test rcube_message_header_sorter class
 *
 * @package Tests
 */
class Framework_MessageHeaderSorter extends PHPUnit_Framework_TestCase
{
    function test_class()
    {
        $sorter = new rcube_message_header_sorter;
        $this->assertInstanceOf('rcube_message_header_sorter', $sorter);
    }

    function test_sort_headers()
    {
        $sorter = new rcube_message_header_sorter;
        $sorter->set_index(array(3, 1, 2));

        $h1 = new rcube_message_header;
        $h1->uid = 1;
        $h2 = new rcube_message_header;
        $h2->uid = 2;
        $h3 = new rcube_message_header;
        $h3->uid = 3;

        $headers = array(1 => $h1, 2 => $h2, 3 => $h3);
        $sorter->sort_headers($headers);

        $keys = array_keys($headers);
        $this->assertSame(array(3, 1, 2), $keys);
    }

    function test_sort_headers_with_unknown_uids()
    {
        $sorter = new rcube_message_header_sorter;
        $sorter->set_index(array(2, 1));

        $h1 = new rcube_message_header;
        $h1->uid = 1;
        $h2 = new rcube_message_header;
        $h2->uid = 2;
        $h99 = new rcube_message_header;
        $h99->uid = 99;

        $headers = array(1 => $h1, 2 => $h2, 99 => $h99);
        $sorter->sort_headers($headers);

        $keys = array_keys($headers);
        // UID 99 is unknown (position -1), so it sorts before known UIDs
        $this->assertSame(99, $keys[0]);
    }

    function test_sort_single_element()
    {
        $sorter = new rcube_message_header_sorter;
        $sorter->set_index(array(5));

        $h = new rcube_message_header;
        $h->uid = 5;

        $headers = array(5 => $h);
        $sorter->sort_headers($headers);

        $this->assertSame(array(5), array_keys($headers));
    }

    function test_sort_empty_headers()
    {
        $sorter = new rcube_message_header_sorter;
        $sorter->set_index(array(1, 2, 3));

        $headers = array();
        $sorter->sort_headers($headers);

        $this->assertSame(array(), $headers);
    }
}
