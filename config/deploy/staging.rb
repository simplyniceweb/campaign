server 'da07.qabana.nl:2584', user: 'qampagne', roles: %w{app db web}
set :deploy_to, '~/domains/qampagne-staging.da07.qabana.nl'
set :branch, 'staging'