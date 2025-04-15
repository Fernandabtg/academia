module.exports = function(grunt) {

    // Project configuration.
    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),

        concat: {
            dist: {
                src: ['assets/js/admin/inc/**/*.js'],
                dest: 'assets/js/admin/app.js',
            },
        },
        uglify: {
            options: {
                mangle: false
            },
            my_target: {
                files: {
                    'assets/js/admin/app.min.js': ['assets/js/admin/app.js']
                }
            }
        },
        less: {
            development: {
                options: {
                    paths: ["css"]
                },
                files: {
                    "assets/css/admin/inc/app.css": "assets/less/admin/app.less"
                },
                cleancss: true
            },

        },
        csssplit: {
            your_target: {
                src: ['assets/css/admin/inc/app.css'],
                dest: 'assets/css/admin/inc/app.css',
                options: {
                    maxSelectors: 4000,
                    suffix: '_'
                }
            },
        },
        cssmin: {
            options: {
                keepSpecialComments: 0
            },
            target: {
                files: {
                    'assets/css/admin/app_1.min.css': ['assets/css/admin/inc/app_1.css'],
                    'assets/css/admin/app_2.min.css': ['assets/css/admin/inc/app_2.css'],
                }
            }
        },
        copy: {
            main: {
                expand: true,
                cwd: '',
                src: [
                    "**/*",
                    "**/.htaccess",
                    '!**/node_modules/**',
                    '!**/.idea/**',
                    '!**/*.text**',
                    '!**/*.txt**',
                    '!**/.DS_Store**',
                    '!**/assets/less/admin/**',
                    '!**/assets/less/**',
                    '!**/assets/js/admin/inc/**',
                    '!**/assets/js/admin/app.js**',
                    '!**/assets/js/src/**',
                    '!**/uploads/**',
                    '!**/package.json**',
                    '!**/gruntfile.js**',
                    '!**/assets/css/admin/inc/**',
                    '!**/Gulpfile.js',
                    '!**/composer.json',
                    '!**/composer.lock',
                    '**/uploads/**/small/.gitignore',
                    '!**/composer.lock',
                    '!**/readme.md'
                ],
                dest: 'dist/'
            },
        },
        clean: {
            dist: ['dist'],
            bundles: [
                'dist/**'
            ],
        },
        watch: {
            less: {
                files: ['assets/less/admin/**/*.less'], // which files to watch
                tasks: ['less', 'csssplit', 'cssmin']
            },
            js: {
                files: ['assets/js/admin/inc/**/*.js'], // which files to watch
                tasks: ['concat', 'uglify']
            }

        },
        imagemin: {
            dist: {
              files: [{
                expand: true,
                cwd: 'dist/assets/img/',
                src: ['**/*.{png,jpg,gif}'],
                dest: 'dist/assets/img/'
              }]
            }
        }
    });

    // Load the plugin that provides the "less" task.
    grunt.loadNpmTasks('grunt-contrib-less');
    grunt.loadNpmTasks('grunt-csssplit');
    grunt.loadNpmTasks('grunt-contrib-watch');
    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.loadNpmTasks('grunt-contrib-cssmin');
    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.loadNpmTasks('grunt-contrib-copy');
    grunt.loadNpmTasks('grunt-contrib-clean');
    grunt.loadNpmTasks('grunt-contrib-imagemin');

    grunt.registerTask('default', ['concat','uglify','less','csssplit','cssmin']);

    grunt.registerTask('dist', ['clean','copy', 'imagemin']);

};