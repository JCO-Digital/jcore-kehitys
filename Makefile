theme := wp-content/themes/ilme
lohko := wp-content/plugins/lohko
tulossa := wp-content/plugins/jcore-tulossa
.PHONY: all dev ci ci-install ci-tulossa install build watch watch-theme watch-lohko clean

all: install build

dev: install watch

ci: ci-install build ci-tulossa

ci-install:
	composer install --no-dev --no-interaction --optimize-autoloader
	pnpm i

# jcore-tulossa is its own pnpm project, outside the workspace. The deploy build has no
# WP-CLI, so its PHP translations (.mo) are made with msgfmt where that is installed.
ci-tulossa:
	cd $(tulossa) && pnpm install --frozen-lockfile
	cd $(tulossa) && composer install --no-dev --no-interaction --optimize-autoloader
	cd $(tulossa) && pnpm build && pnpm make-json
	cd $(tulossa)/languages && if command -v msgfmt > /dev/null; then for po in *.po; do msgfmt -o "$$(basename "$$po" .po).mo" "$$po"; done; else echo "msgfmt not found, no .mo files"; fi

install:
	composer install
	pnpm i

build:
	cd $(theme) && ${MAKE} build
	cd $(lohko) && ${MAKE} build

watch:
	${MAKE} -j 2 watch-theme watch-lohko

watch-theme:
	cd $(theme) && ${MAKE} watch

watch-lohko:
	cd $(lohko) && ${MAKE} watch

clean:
	cd $(theme) && ${MAKE} clean
	cd $(lohko) && ${MAKE} clean
	rm -rf node_modules
	rm -rf vendor
