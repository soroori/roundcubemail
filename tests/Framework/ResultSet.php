<?php

/**
 * Test class to test rcube_result_set class
 *
 * @package Tests
 */
class Framework_ResultSet extends PHPUnit_Framework_TestCase
{

    /**
     * Class constructor
     */
    function test_class()
    {
        $object = new rcube_result_set;

        $this->assertInstanceOf('rcube_result_set', $object, "Class constructor");
    }

    function test_constructor_defaults()
    {
        $set = new rcube_result_set;

        $this->assertSame(0, $set->count);
        $this->assertSame(0, $set->first);
        $this->assertSame(false, $set->searchonly);
        $this->assertSame(array(), $set->records);
    }

    function test_constructor_with_params()
    {
        $set = new rcube_result_set(42, 10);

        $this->assertSame(42, $set->count);
        $this->assertSame(10, $set->first);
    }

    function test_add()
    {
        $set = new rcube_result_set;
        $set->add(array('name' => 'Alice'));
        $set->add(array('name' => 'Bob'));

        $this->assertCount(2, $set->records);
        $this->assertSame('Alice', $set->records[0]['name']);
        $this->assertSame('Bob', $set->records[1]['name']);
    }

    function test_iterate()
    {
        $set = new rcube_result_set;
        $set->add(array('id' => 1));
        $set->add(array('id' => 2));
        $set->add(array('id' => 3));

        $first = $set->iterate();
        $this->assertSame(1, $first['id']);

        $second = $set->iterate();
        $this->assertSame(2, $second['id']);

        $third = $set->iterate();
        $this->assertSame(3, $third['id']);
    }

    function test_first()
    {
        $set = new rcube_result_set;
        $set->add(array('id' => 10));
        $set->add(array('id' => 20));

        // Advance the internal pointer
        $set->iterate();
        $set->iterate();

        // first() should reset and return the first record
        $result = $set->first();
        $this->assertSame(10, $result['id']);
    }

    function test_seek()
    {
        $set = new rcube_result_set;
        $set->add(array('id' => 'a'));
        $set->add(array('id' => 'b'));
        $set->add(array('id' => 'c'));

        $set->seek(2);
        $result = $set->iterate();
        $this->assertSame('c', $result['id']);
    }

    function test_iterator_interface()
    {
        $set = new rcube_result_set;
        $set->add(array('name' => 'one'));
        $set->add(array('name' => 'two'));
        $set->add(array('name' => 'three'));

        $names = array();
        foreach ($set as $key => $record) {
            $names[] = $record['name'];
        }

        $this->assertSame(array('one', 'two', 'three'), $names);
    }

    function test_rewind()
    {
        $set = new rcube_result_set;
        $set->add(array('v' => 1));
        $set->add(array('v' => 2));

        $set->iterate();
        $set->rewind();

        $this->assertSame(0, $set->key());
        $this->assertSame(1, $set->current()['v']);
    }

    function test_valid()
    {
        $set = new rcube_result_set;
        $set->add(array('x' => 1));

        $this->assertTrue($set->valid());

        $set->seek(5);
        $this->assertFalse($set->valid());
    }

    function test_empty_set_iteration()
    {
        $set = new rcube_result_set;

        $count = 0;
        foreach ($set as $record) {
            $count++;
        }

        $this->assertSame(0, $count);
    }
}
