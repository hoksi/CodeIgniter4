<?php

// If $_POST['shirts'] contains ['small', 'large']:
echo form_multiselect('shirts[]', $options);
/*
 * Would produce:
 * <select name="shirts[]" multiple="multiple">
 *     <option value="small" selected="selected">Small Shirt</option>
 *     <option value="med">Medium Shirt</option>
 *     <option value="large" selected="selected">Large Shirt</option>
 *     <option value="xlarge">Extra Large Shirt</option>
 * </select>
 */
