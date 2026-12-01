const { src, dest, watch, series } = require('gulp');

const sass = require('gulp-sass')(require('sass'));
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const concat = require('gulp-concat');

const themeBase = 'wp-content/themes/Unity/assets/';

// SCSS → min.css
function styles() {
    return src(themeBase + 'scss/**/*.scss')
        .pipe(sass().on('error', sass.logError))
        .pipe(cleanCSS())
        .pipe(concat('min.css'))
        .pipe(dest(themeBase + 'min'));
}

// JS → min.js
function scripts() {
    return src(themeBase + 'js/**/*.js')
        .pipe(uglify())
        .pipe(concat('min.js'))
        .pipe(dest(themeBase + 'min'));
}

// Watch
function watcher() {
    watch(themeBase + 'scss/**/*.scss', styles);
    watch(themeBase + 'js/**/*.js', scripts);
}

exports.default = series(styles, scripts, watcher);