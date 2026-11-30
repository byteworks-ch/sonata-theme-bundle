import Translation from '../sonata/core/translation';

/*
 * A text of the theme from the meta tag "sonata-translations" of the layout (the theme's layouts add their keys to
 * Sonata's); the English one on a page without it (e.g. a project's own layout).
 */
export default function label(key, english) {
    try {
        return Translation.trans(key) ?? english;
    } catch {
        return english;
    }
}
