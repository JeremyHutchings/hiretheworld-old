ssh htw@hiretheworld.com "cd ~/public_html/hiretheworld.com/mkt; git checkout master; git pull; git add .; git commit -m \"* Auto adding the blog files\"; git push;"
git stash
git checkout production
git pull origin production
git checkout master
git pull origin master
git submodule update
cd mkt
git checkout master
git pull origin master
cd ..
git add mkt
git commit -m "* Updating the mkt submodule"
git push
git checkout production
git pull origin production
git merge master
git push
ssh htw@hiretheworld.com "cd ~/public_html/hiretheworld.com; git checkout production; git pull; git submodule update;"

