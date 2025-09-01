<?php
/**
 * Table Header thead class.
 *
 * defines a table header
 *
 * @package DOM
 */
class Dom_THEADtag extends Dom_TABLEtag {
    protected $_tag = "thead";

    /**
     * The factory method.
     *
     * @param mixed - the content for the tag
     * @return THEADtag object
     */
    public static function factory() {
        $num_args = func_num_args();
        if (!$num_args) {
            return new Dom_THEADtag;
        } else {
            $arg_list = func_get_args();
            return new Dom_THEADtag(NULL, $arg_list);
        }
    }
} // THEAD