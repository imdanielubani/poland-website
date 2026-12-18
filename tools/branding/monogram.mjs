/**
 * RAVHOLD "RH" monogram — geometry on a 100 × 100 grid.
 *
 * Construction: a shared left stem carries the R; the R's bowl closes into a
 * bar that continues as the crossbar of the H and locks into the right stem.
 * The R's leg runs diagonally between the two stems. Stroke weight is a
 * uniform 14 units, giving a solid, architectural mark that stays legible
 * down to 16 px and translates cleanly into a stamp or emboss.
 */
export const MONOGRAM_VIEWBOX = '0 0 100 100';

export const MONOGRAM_PATH = [
    // left stem (R + H)
    'M8 14H22V86H8Z',
    // right stem (H)
    'M78 14H92V86H78Z',
    // R bowl (outer clockwise, counter anticlockwise — nonzero fill)
    'M22 14H40A21.5 21.5 0 0 1 40 57H22Z',
    'M22 28V43H40A7.5 7.5 0 0 0 40 28Z',
    // bowl base continues as the H crossbar into the right stem
    'M40 43H78V57H40Z',
    // R leg
    'M34 57H49L66 86H51Z',
].join(' ');

/** Returns monogram <path> scaled to `size` at (x, y). */
export function monogram(x, y, size, fill) {
    const s = size / 100;
    return `<path transform="translate(${x} ${y}) scale(${s})" fill="${fill}" d="${MONOGRAM_PATH}"/>`;
}
