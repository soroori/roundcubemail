<?php

/*
 +-----------------------------------------------------------------------+
 | program/steps/addressbook/move.inc                                    |
 |                                                                       |
 | This file is part of the Roundcube Webmail client                     |
 | Copyright (C) 2007-2013, The Roundcube Dev Team                       |
 |                                                                       |
 | Licensed under the GNU General Public License version 3 or            |
 | any later version with exceptions for skins & plugins.                |
 | See the README file for a full license statement.                     |
 |                                                                       |
 | PURPOSE:                                                              |
 |   Move a contact record from one direcotry to another                 |
 +-----------------------------------------------------------------------+
 | Author: Thomas Bruederli <roundcube@gmail.com>                        |
 | Author: Aleksander Machniak <alec@alec.pl>                            |
 +-----------------------------------------------------------------------+
*/

// only process ajax requests
if (!$OUTPUT->ajax_call) {
    return;
}

$cids         = rcmail_get_cids();
$target       = rcube_utils::get_input_value('_to', rcube_utils::INPUT_POST);
$target_group = rcube_utils::get_input_value('_togid', rcube_utils::INPUT_POST);

$all      = 0;
$deleted  = 0;
$success  = 0;
$errormsg = 'moveerror';
$maxnum   = $RCMAIL->config->get('max_group_members', 0);
$page     = !empty($_SESSION['page']) ? $_SESSION['page'] : 1;

foreach ($cids as $source => $source_cids) {
    // Something wrong, target not specified
    if (!strlen($target)) {
        break;
    }

    // It maight happen when moving records from search result
    // Do nothing, go to next source
    if ((string)$target === (string)$source) {
        continue;
    }

    $CONTACTS = $RCMAIL->get_address_book($source);
    $TARGET   = $RCMAIL->get_address_book($target);

    if (!$TARGET || !$TARGET->ready || $TARGET->readonly) {
        break;
    }

    if (!$CONTACTS || !$CONTACTS->ready || $CONTACTS->readonly) {
        continue;
    }

    // filter out groups before transfer
    foreach ($source_cids as $idx => $cid) {
        $a_record = $CONTACTS->get_record($cid, true);
        if ($a_record['_type'] == 'group') {
            unset($source_cids[$idx]);
        }
    }

    $ids = rcmail_transfer_contacts($CONTACTS, $TARGET, $source_cids, $target, $target_group, $maxnum, $success, $errormsg);

    // remove source contacts
    if ($success && !empty($source_cids)) {
        $all   += count($source_cids);
        $plugin = $RCMAIL->plugins->exec_hook('contact_delete', array(
            'id' => $source_cids, 'source' => $source));

        $del_status = !$plugin['abort'] ? $CONTACTS->delete($source_cids) : $plugin['result'];

        if ($del_status) {
            $deleted += $del_status;
        }
    }
}

if (!$deleted || $deleted != $all) {
    // update saved search after data changed
    if ($deleted) {
        rcmail_search_update();
    }
    $OUTPUT->command('list_contacts');
}
else {
    rcmail_contact_list_update($CONTACTS, $deleted, $page);
}

if (!$success)
    $OUTPUT->show_message($errormsg, 'error');
else
    $OUTPUT->show_message('movesuccess', 'notice', array('nr' => $success));

// send response
$OUTPUT->send();
