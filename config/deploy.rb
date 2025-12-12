# config valid only for current version of Capistrano 
# lock '3.4.0'
 
set :application, 'qampagne' 
set :repo_url, 'ssh://git@git.qabana.nl:2584/Qabana/qampagne.git'
 
# Default branch is :master 
ask :branch, `git rev-parse --abbrev-ref HEAD`.chomp

set :tmp_dir, '/home/qampagne/tmp' 
 
# Default value for :linked_files is [] 
set :linked_files, fetch(:linked_files, []).push('.env.local') 
 
# Default value for linked_dirs is [] 
# set :linked_dirs, fetch(:linked_dirs, []).push('public/upload','public/media')
 
# Default value for default_env is {} 
# set :default_env, { path: "/opt/ruby/bin:$PATH" } 
 
# Default value for keep_releases is 5 
# set :keep_releases, 5 
set :composer_install_flags, '--no-dev --no-interaction --optimize-autoloader --ignore-platform-reqs' 
# SSHKit.config.command_map[:composer] = "php #{shared_path.join("composer.phar")}"
SSHKit.config.command_map[:composer] = "php /usr/bin/composer.phar"
 
namespace :deploy do 
  desc 'Restart application' 
  task :restart do 
    on roles(:app), in: :sequence, wait: 5 do 

     # execute "cd #{release_path} && ./vendor/bin/doctrine orm:clear-cache:query"
     # execute "cd #{release_path} && ./vendor/bin/doctrine orm:clear-cache:result"
     # execute "cd #{release_path} && ./vendor/bin/doctrine orm:clear-cache:metadata"
     #  execute "cd #{release_path} && ./vendor/bin/doctrine orm:schema-tool:update --force"
     # execute "cd #{release_path} && php bin/console doctrine:migrations:diff && php bin/console doctrine:migrations:migrate"
     execute "cd #{release_path} && php bin/console doctrine:schema:update --force"
     execute "cd #{release_path} && php bin/console cache:clear"
      execute "cd #{release_path} && source ~/.bashrc && nvm install"
      execute "cd #{release_path} && source ~/.bashrc && npm install --prod"
      execute "cd #{release_path} && source ~/.bashrc && npm run build --prod"
     
     # execute "cd #{release_path} && php bin/console elfinder:install"
     # execute "cd #{release_path} && php bin/console liip:imagine:cache:remove"
      
    end 
  end 
   
  after :publishing, :restart 
 
  #after :restart, :clear_cache do 
  #  on roles(:web), in: :groups, limit: 3, wait: 10 do 
  #     execute "curl -s 'https://qampagne.da07.qabana.nl/cache_clear.php' > /dev/null"
  #  end 
  #end 
 
end
