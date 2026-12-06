/**
 * @author quocdaijr
 * @time 14/05/2019
 * @version 1.0
 */

/**
 * @param w natural_width
 * @param h natural_height
 * @param odd
 * @param ratio
 * @param min_w min_width
 * @param min_h min_height
 * @param max_w max_width
 * @param max_h max_height
 *
 * @return boolean
 * */
function validateSizeImage(w, h, odd, ratio, min_w, min_h, max_w, max_h) {

    if (!(min_h === undefined || min_w === undefined)) {
        if (h < min_h || w < min_w) {
            return false;
        }
    }

    if (!(max_h === undefined || max_w === undefined)) {
        if (h > max_h || w > max_w) {
            return false;
        }
    }

    var n_ratio = parseFloat(w/h);
    var min_d_ratio = parseFloat(ratio) - parseFloat(ratio*odd);
    var max_d_ratio = parseFloat(ratio) + parseFloat(ratio*odd);
    
    if(!(n_ratio < max_d_ratio && n_ratio > min_d_ratio)) {
        return false;
    }

    return true;
}