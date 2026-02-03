const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const autoprefixer = require('gulp-autoprefixer');
const cleanCSS = require('gulp-clean-css');
const rename = require('gulp-rename');
const uglify = require('gulp-uglify');
const concat = require('gulp-concat');
const sourcemaps = require('gulp-sourcemaps');
const plumber = require('gulp-plumber');
const browserSync = require('browser-sync').create();

// Paths
const paths = {
  styles: {
    src: 'assets/scss/**/*.scss',
    dest: './'
  },
  scripts: {
    src: 'assets/js/src/**/*.js',
    dest: 'assets/js/'
  }
};

// BrowserSync configuration
// Update the proxy URL to match your local development URL
const browserSyncConfig = {
  proxy: 'http://brochure-site.local', // Updated to your local URL
  notify: false
};

// Compile SCSS to CSS
function styles() {
  return gulp.src(paths.styles.src)
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(autoprefixer())
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest(paths.styles.dest))
    .pipe(browserSync.stream());
}

// Minify CSS for production
function stylesMin() {
  return gulp
    .src(paths.styles.src)
    .pipe(plumber())
    .pipe(sass({
      outputStyle: 'compressed',
      includePaths: ['node_modules']
    }))
    .pipe(autoprefixer({
      cascade: false
    }))
    .pipe(cleanCSS())
    .pipe(gulp.dest(paths.styles.dest))
    .on('end', function() {
      console.log('✓ Production styles compiled successfully');
    });
}

// Concatenate and minify JavaScript
function scripts() {
  return gulp
    .src(paths.scripts.src)
    .pipe(plumber())
    .pipe(sourcemaps.init())
    .pipe(concat('scripts.js'))
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest(paths.scripts.dest))
    .pipe(rename({ suffix: '.min' }))
    .pipe(uglify())
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest(paths.scripts.dest))
    .pipe(browserSync.stream())
    .on('end', function() {
      console.log('✓ Scripts compiled successfully');
    });
}

// Watch files
function watchFiles() {
  browserSync.init(browserSyncConfig);
  
  gulp.watch(paths.styles.src, { delay: 1000 }, styles)
    .on('change', function(path) {
      console.log('SCSS file changed: ' + path);
    });
    
  gulp.watch(paths.scripts.src, { delay: 1000 }, scripts);
  
  gulp.watch(['**/*.php', '!node_modules/**'], { 
    delay: 1000,
    ignored: /node_modules/ 
  }).on('change', browserSync.reload);
}

// Define complex tasks
const watch = gulp.parallel(watchFiles);
const build = gulp.series(gulp.parallel(stylesMin, scripts));

// Export tasks
exports.styles = styles;
exports.scripts = scripts;
exports.watch = watch;
exports.build = build;
exports.default = watch;