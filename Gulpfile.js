// Include gulp
var gulp = require('gulp'); 

// Include Our Plugins
var less    = require('gulp-less');
var concat  = require('gulp-concat');
var uglify  = require('gulp-uglify');
var rename  = require('gulp-rename');
var cssmin  = require('gulp-cssmin');


gulp.task('less', function() {
    return gulp.src('assets/less/src/style.less')
        .pipe(rename('style.min.css'))
        .pipe(less())
        .pipe(cssmin())
        .pipe(gulp.dest('assets/css'))
});

gulp.task('cssmin', function() {
    return gulp.src('assets/css/style.css')
        .pipe(rename('style.min.css'))
        .pipe(cssmin())
        .pipe(gulp.dest('assets/css'))
});

gulp.task('cssvendor', function() {
    return gulp.src('assets/css/vendor/*.css')
        .pipe(concat('vendor.css'))
        .pipe(gulp.dest('assets/css'))
        .pipe(rename('vendor.min.css'))
        .pipe(cssmin())
        .pipe(gulp.dest('assets/css'));
});


gulp.task('scripts', function() {
    return gulp.src('assets/js/src/scripts.js')
        .pipe(rename('script.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('assets/js'));
});


gulp.task('plugins', function() {
    return gulp.src('assets/js/src/plugins.js')
        .pipe(rename('plugins.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('assets/js'));
});

// Watch Files For Changes
gulp.task('watch', function() { // 
    gulp.watch('assets/less/src/*.less', ['less']);
    gulp.watch('assets/css/style.css', ['cssmin']);
    gulp.watch('assets/css/vendor/*.css', ['cssvendor']);
    gulp.watch('assets/js/src/scripts.js', ['scripts']);
    gulp.watch('assets/js/src/plugins.js', ['plugins']);
});

// Default Task
gulp.task('default', ['watch']);
