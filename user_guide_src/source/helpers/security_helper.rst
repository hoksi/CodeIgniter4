###############
Security Helper
###############

The Security Helper file contains security related functions.

.. contents::
    :local:
    :depth: 2

Loading this Helper
===================

This helper is loaded using the following code:

.. literalinclude:: security_helper/001.php

Available Functions
===================

The following functions are available:

.. php:function:: sanitize_filename($filename[, $relativePath = false])

    :param    string    $filename: Filename
    :param    bool      $relativePath: Whether the relative path is acceptable (available since v4.6.2)
    :returns:    Sanitized file name
    :rtype:    string

    Provides protection against directory traversal.

    Backslashes are always removed. If ``$relativePath`` is ``true``, forward slashes are
    preserved to allow relative paths such as ``path/to/file.txt``, while parent-directory
    sequences (``../``) and leading forward slashes are removed.

    .. note:: When passing relative paths to this helper, use forward slashes (``/``) as
        directory separators, including on Windows.

    For more info, please see the :doc:`Security Library <../libraries/security>`
    documentation.

.. php:function:: strip_image_tags($str)

    :param    string    $str: Input string
    :returns:    The input string with no image tags
    :rtype:    string

    This function replaces image tags with their ``src`` values and removes tags
    without ``src``. It does not sanitize HTML or escape the returned values. Use
    appropriate escaping when displaying the result as text.

    .. note:: If tag replacement fails or the iteration limit is reached, any
        remaining ``<img`` prefixes are escaped as ``&lt;img``, so the result may
        contain escaped tag text.

    Example:

    .. literalinclude:: security_helper/002.php

.. php:function:: encode_php_tags($str)

    :param    string    $str: Input string
    :returns:    Safely formatted string
    :rtype:    string

    This is a security function that converts PHP tags to entities.

    Example:

    .. literalinclude:: security_helper/003.php
