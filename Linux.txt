# Linux Essentials CTF Cheat Sheet

Focused only on **general Linux commands useful in CTFs**.
Disk forensics, networking, and decoder commands are excluded.

---

# 1. Navigation

```bash
pwd
```

Show your current directory.

```bash
ls
```

List files and folders.

```bash
ls -la
```

List everything, including hidden files.

```bash
ls -lah
```

List everything with human-readable file sizes.

```bash
cd <directory>
```

Enter a directory.

```bash
cd ..
```

Go back one directory.

```bash
cd ~
```

Go to your home directory.

```bash
cd -
```

Go back to your previous directory.

---

# 2. Create Files and Directories

```bash
touch <file>
```

Create an empty file.

Example:

```bash
touch notes.txt
```

```bash
mkdir <directory>
```

Create a directory.

```bash
mkdir -p folder/subfolder
```

Create nested directories.

---

# 3. Copy, Move, Rename

```bash
cp <file> <destination>
```

Copy a file.

```bash
cp -r <directory> <destination>
```

Copy an entire directory.

```bash
mv <file> <destination>
```

Move a file.

It can also rename files:

```bash
mv old.txt new.txt
```

---

# 4. Delete Files

```bash
rm <file>
```

Delete a file.

```bash
rm -r <directory>
```

Delete a directory recursively.

```bash
rm -rf <directory>
```

Force-delete a directory and everything inside it.

Use carefully.

Never casually run something like:

```bash
sudo rm -rf /*
```

---

# 5. View Files

```bash
cat <file>
```

Print the whole file.

```bash
less <file>
```

Open a large file in a scrollable viewer.

Inside `less`:

```text
/pattern
```

Search for text.

```text
n
```

Go to the next result.

```text
q
```

Quit.

```bash
head <file>
```

Show the first 10 lines.

```bash
head -n 50 <file>
```

Show the first 50 lines.

```bash
tail <file>
```

Show the last 10 lines.

```bash
tail -n 50 <file>
```

Show the last 50 lines.

---

# 6. Grep — Search Inside Files

```bash
grep "pattern" <file>
```

Search for text inside a file.

Example:

```bash
grep "flag" output.txt
```

```bash
grep -i "flag" output.txt
```

Ignore uppercase/lowercase.

Matches:

```text
flag
FLAG
Flag
```

```bash
grep -n "flag" output.txt
```

Show matching line numbers.

```bash
grep -r "pattern" <directory>
```

Search recursively through a directory.

Example:

```bash
grep -r "flag" .
```

Search the current directory and all subdirectories.

```bash
grep -Rni "flag" .
```

Useful CTF combination:

* `-R` = recursive
* `-n` = line numbers
* `-i` = ignore case

```bash
grep -v "pattern" <file>
```

Show lines that do **not** contain the pattern.

```bash
grep -E "flag|password|secret" <file>
```

Search for multiple possible words.

Useful CTF search:

```bash
grep -RniE "flag|password|secret|token|key" . 2>/dev/null
```

---

# 7. Find — Search Files and Directories

`find` searches for filenames, directories, sizes, permissions, and other filesystem properties.

```bash
find <directory> -name "filename"
```

Example:

```bash
find . -name "flag.txt"
```

```bash
find . -iname "*flag*"
```

Search filenames containing `flag` without caring about capitalization.

```bash
find . -type f
```

Show files only.

```bash
find . -type d
```

Show directories only.

```bash
find . -type f -name "*.txt"
```

Find all `.txt` files.

```bash
find . -type f -size +10M
```

Find files larger than 10 MB.

```bash
find . -type f -size -1k
```

Find files smaller than 1 KB.

```bash
find . -type f -executable
```

Find executable files.

```bash
find . -type f -perm /111
```

Another way to find executable files.

```bash
find . -type f -mtime -1
```

Find files modified within roughly the last day.

---

# 8. Search Everywhere

Search filenames:

```bash
find . -type f | grep -Ei "flag|secret|pass|key|backup"
```

Search file contents:

```bash
grep -aRniE "flag|secret|password|token|key" . 2>/dev/null
```

Very useful during CTF enumeration.

---

# 9. Identify File Types

Never completely trust the filename extension.

```bash
file <file>
```

Example:

```bash
file mystery.jpg
```

A file called `.jpg` could actually be something else.

Check everything:

```bash
file *
```

Recursive:

```bash
find . -type f -exec file {} \;
```

---

# 10. Strings

Useful for checking binaries and unknown files.

```bash
strings <file>
```

Extract readable text.

Example:

```bash
strings challenge
```

Search the output:

```bash
strings challenge | grep -i flag
```

Search several interesting words:

```bash
strings challenge | grep -Ei "flag|password|secret|token|key"
```

Only strings at least 6 characters long:

```bash
strings -n 6 challenge
```

Scan the entire file:

```bash
strings -a challenge
```

---

# 11. Hex Inspection

```bash
xxd <file>
```

View a hexadecimal representation of a file.

```bash
xxd <file> | less
```

Inspect large files.

```bash
xxd -l 128 <file>
```

Show the first 128 bytes.

Alternative:

```bash
hexdump -C <file>
```

---

# 12. File Metadata

```bash
stat <file>
```

Show information including:

* File size
* Permissions
* Owner
* Inode
* Access time
* Modification time
* Metadata change time

Example:

```bash
stat flag.txt
```

---

# 13. Permissions

```bash
ls -l
```

Show file permissions.

Example:

```text
-rwxr-xr--
```

```bash
chmod +x <file>
```

Make a file executable.

Example:

```bash
chmod +x script.sh
```

```bash
chmod 755 <file>
```

Owner can read/write/execute, everyone else can read/execute.

```bash
chmod 644 <file>
```

Common normal-file permissions.

---

# 14. Ownership

```bash
whoami
```

Show your username.

```bash
id
```

Show:

* UID
* GID
* Groups

```bash
groups
```

Show your groups.

```bash
chown <user> <file>
```

Change file owner.

Usually requires privileges.

---

# 15. Sudo

```bash
sudo <command>
```

Run a command with elevated privileges.

```bash
sudo -l
```

Show which commands the current user may run through `sudo`.

Important during authorized Linux CTF challenges.

---

# 16. Bash Scripts

Run a shell script:

```bash
bash script.sh
```

If it is executable:

```bash
./script.sh
```

If permission is denied:

```bash
chmod +x script.sh
./script.sh
```

Check Bash syntax:

```bash
bash -n script.sh
```

Debug a Bash script:

```bash
bash -x script.sh
```

This prints commands as they execute.

---

# 17. Python Scripts

Run Python:

```bash
python3 script.py
```

Pass an argument:

```bash
python3 script.py input.txt
```

Pass multiple arguments:

```bash
python3 script.py input.txt output.txt
```

Check available arguments:

```bash
python3 script.py -h
```

or:

```bash
python3 script.py --help
```

Example:

```bash
python3 decrypt.py -h
```

Do not assume options such as `-p` or `-d` exist. They depend on how the script was programmed.

---

# 18. Executable Programs

Run a program in the current directory:

```bash
./program
```

If permission is denied:

```bash
chmod +x program
./program
```

Check what it is first:

```bash
file program
```

Then:

```bash
strings program
```

---

# 19. Command Help

```bash
<command> --help
```

Example:

```bash
grep --help
```

```bash
man <command>
```

Open the manual.

Example:

```bash
man find
```

Search inside the manual with:

```text
/pattern
```

Quit:

```text
q
```

---

# 20. Which Command Is Running?

```bash
which <command>
```

Example:

```bash
which python3
```

```bash
command -v <command>
```

Another reliable method.

```bash
whereis <command>
```

Show possible executable/manual locations.

---

# 21. Sort

```bash
sort file.txt
```

Sort lines alphabetically.

```bash
sort -n file.txt
```

Sort numerically.

```bash
sort -r file.txt
```

Reverse order.

```bash
sort -nr file.txt
```

Numeric descending order.

---

# 22. Uniq

```bash
uniq file.txt
```

Remove adjacent duplicate lines.

Usually combine it with `sort`:

```bash
sort file.txt | uniq
```

Show only lines that appear once:

```bash
sort file.txt | uniq -u
```

Count occurrences:

```bash
sort file.txt | uniq -c
```

Sort most common first:

```bash
sort file.txt | uniq -c | sort -nr
```

Very useful for logs and large text datasets.

---

# 23. wc

```bash
wc file.txt
```

Show line, word, and byte counts.

```bash
wc -l file.txt
```

Count lines.

```bash
wc -w file.txt
```

Count words.

```bash
wc -c file.txt
```

Count bytes.

---

# 24. Cut

Extract columns from text.

```bash
cut -d ':' -f1 file.txt
```

* `-d` = delimiter
* `-f` = field

Example:

```bash
echo "admin:password123" | cut -d ':' -f1
```

Result:

```text
admin
```

Second field:

```bash
echo "admin:password123" | cut -d ':' -f2
```

Result:

```text
password123
```

---

# 25. Awk

Print a column:

```bash
awk '{print $1}' file.txt
```

Print first and third columns:

```bash
awk '{print $1,$3}' file.txt
```

Custom delimiter:

```bash
awk -F ':' '{print $1}' file.txt
```

Useful when parsing logs or command output.

---

# 26. Sed

Replace text:

```bash
sed 's/old/new/g' file.txt
```

Print one line:

```bash
sed -n '20p' file.txt
```

Print line range:

```bash
sed -n '20,40p' file.txt
```

---

# 27. Diff

Compare two files:

```bash
diff file1.txt file2.txt
```

Side-by-side:

```bash
diff -y file1.txt file2.txt
```

Useful when a challenge provides an original and modified file.

---

# 28. Pipes

A pipe:

```bash
|
```

takes output from one command and sends it into another.

Example:

```bash
strings challenge | grep -i flag
```

Another:

```bash
cat file.txt | sort | uniq -c | sort -nr
```

---

# 29. Output Redirection

Save output:

```bash
command > output.txt
```

Example:

```bash
strings challenge > strings.txt
```

Append instead of overwrite:

```bash
command >> output.txt
```

Hide errors:

```bash
command 2>/dev/null
```

Example:

```bash
find / -name "flag.txt" 2>/dev/null
```

Save errors:

```bash
command 2> errors.txt
```

Save normal output and errors:

```bash
command > output.txt 2>&1
```

---

# 30. Tee

Display output while also saving it.

```bash
command | tee output.txt
```

Example:

```bash
strings challenge | tee strings.txt
```

Append:

```bash
command | tee -a output.txt
```

---

# 31. xargs

Take output from one command and use it as arguments for another.

Example:

```bash
find . -name "*.txt" | xargs grep -i "flag"
```

Safer when filenames contain spaces:

```bash
find . -name "*.txt" -print0 | xargs -0 grep -i "flag"
```

---

# 32. Environment Variables

```bash
env
```

Show environment variables.

```bash
printenv
```

Same general purpose.

Show one variable:

```bash
echo $PATH
```

Search interesting variables:

```bash
env | grep -Ei "flag|password|secret|token|key"
```

Useful in CTF containers and challenge shells.

---

# 33. Shell History

```bash
history
```

Show previously executed commands.

Search it:

```bash
history | grep -Ei "flag|password|secret|ssh|python"
```

Bash history file:

```bash
cat ~/.bash_history
```

Sometimes CTF challenges intentionally leave useful commands or clues here.

---

# 34. Hidden Files

Always check:

```bash
ls -la
```

Search hidden files:

```bash
find . -name ".*"
```

Common interesting files:

```text
.bash_history
.env
.git/
.ssh/
.config/
.cache/
```

---

# 35. Check `.env`

Find `.env` files:

```bash
find . -name ".env" 2>/dev/null
```

Read:

```bash
cat .env
```

In CTF challenges these can contain deliberately exposed:

* Passwords
* API keys
* Tokens
* Database settings
* Challenge secrets

---

# 36. Linux User Files

```bash
cat /etc/passwd
```

Show local users.

```bash
cat /etc/group
```

Show groups.

```bash
ls -la /home
```

Show user home directories.

```bash
ls -la ~
```

Inspect your own home directory.

---

# 37. Process Checking

```bash
ps
```

Show your processes.

```bash
ps aux
```

Show detailed process information.

Search:

```bash
ps aux | grep <name>
```

Example:

```bash
ps aux | grep python
```

```bash
top
```

Live process monitor.

```bash
htop
```

Friendlier version if installed.

---

# 38. Kill Processes

```bash
kill <PID>
```

Stop a process.

Example:

```bash
kill 1337
```

Force kill:

```bash
kill -9 <PID>
```

Use `-9` only when normal termination does not work.

---

# 39. System Information

```bash
uname -a
```

Show kernel and system information.

```bash
cat /etc/os-release
```

Show Linux distribution.

```bash
hostname
```

Show system hostname.

```bash
lscpu
```

Show CPU information.

---

# 40. Disk Usage

This is general Linux filesystem usage, not disk forensics.

```bash
df -h
```

Show filesystem storage usage.

```bash
du -sh <directory>
```

Show directory size.

Example:

```bash
du -sh *
```

Show sizes of items in the current directory.

Find biggest items:

```bash
du -ah . | sort -rh | head -20
```

Very useful when trying to locate unusually large files.

---

# 41. Locate

```bash
locate <filename>
```

Search the system's filename database.

Example:

```bash
locate rockyou.txt
```

Unlike `find`, `locate` uses an index and can therefore be much faster.

---

# 42. Temporary Directory

```bash
cd /tmp
```

Common temporary directory.

Create a workspace:

```bash
mkdir /tmp/ctf
cd /tmp/ctf
```

Useful when you need somewhere writable during a challenge.

---

# 43. Check Writable Files

Current directory:

```bash
find . -type f -writable
```

Writable directories:

```bash
find . -type d -writable
```

System-wide in an authorized CTF environment:

```bash
find / -type f -writable 2>/dev/null
```

---

# 44. Check Executable Files

```bash
find . -type f -executable
```

Search current directory recursively.

System binaries:

```bash
ls -la /usr/bin
```

```bash
ls -la /usr/local/bin
```

---

# 45. Search Recently Modified Files

```bash
find . -type f -mtime -1
```

Modified during roughly the last 24 hours.

More precise sorted view:

```bash
find . -type f -printf '%T@ %p\n' | sort -nr | head -50
```

Shows recently modified files first.

---

# 46. Inodes

```bash
ls -li
```

Show inode numbers.

```bash
stat <file>
```

Show detailed inode-related metadata.

Useful when files have unusual hard links or filesystem behavior.

---

# 47. Hard Links

Create:

```bash
ln file.txt hardlink.txt
```

Check inode:

```bash
ls -li
```

If two files have the same inode, they are hard links to the same underlying data.

---

# 48. Symbolic Links

Create:

```bash
ln -s <target> <link>
```

Example:

```bash
ln -s /tmp/file.txt shortcut
```

Inspect links:

```bash
ls -la
```

Resolve where a link points:

```bash
readlink <link>
```

Resolve full path:

```bash
readlink -f <link>
```

---

# 49. Real Path

```bash
realpath <file>
```

Show the absolute path.

Example:

```bash
realpath challenge
```

---

# 50. Check Shell

```bash
echo $SHELL
```

Show configured shell.

```bash
ps -p $$ -o comm=
```

Show the shell currently running.

---

# 51. Useful CTF Linux One-Liners

### Find possible flag filenames

```bash
find . -type f | grep -Ei "flag|secret|password|pass|token|key"
```

### Search inside everything

```bash
grep -aRniE "flag|password|secret|token|key" . 2>/dev/null
```

### Search hidden files

```bash
find . -name ".*"
```

### Search executables

```bash
find . -type f -executable
```

### Search writable files

```bash
find . -type f -writable
```

### Find large files

```bash
find . -type f -size +10M -exec ls -lh {} \;
```

### Find small suspicious files

```bash
find . -type f -size -5k
```

### Recently modified files

```bash
find . -type f -printf '%T@ %p\n' | sort -nr | head
```

### Search environment variables

```bash
env | grep -Ei "flag|password|secret|token|key"
```

### Search shell history

```bash
history | grep -Ei "flag|password|secret|key"
```

### Find `.env`

```bash
find . -name ".env" 2>/dev/null
```

---

# 52. Basic CTF Linux Workflow

When you first get shell access:

```bash
whoami
id
pwd
ls -la
```

Then inspect the current area:

```bash
find . -type f
```

Search filenames:

```bash
find . -type f | grep -Ei "flag|secret|pass|token|key"
```

Search file contents:

```bash
grep -aRniE "flag|secret|password|token|key" . 2>/dev/null
```

Check environment:

```bash
env
```

Check history:

```bash
history
```

Check users:

```bash
cat /etc/passwd
```

Check permissions:

```bash
sudo -l
```

Check processes:

```bash
ps aux
```

Check interesting files:

```bash
find . -name ".env"
find . -type f -executable
find . -type f -writable
```

---

# Commands to Memorize

```bash
pwd
```

Where am I?

```bash
ls -la
```

What is here?

```bash
cd <directory>
```

Move around.

```bash
cat <file>
```

Read a small file.

```bash
less <file>
```

Read a large file.

```bash
file <file>
```

What type of file is this?

```bash
strings <file>
```

What readable text is inside?

```bash
grep -Rni "pattern" .
```

Where does this text appear?

```bash
find . -iname "*pattern*"
```

Where is this file?

```bash
stat <file>
```

What is its metadata?

```bash
chmod +x <file>
```

Make executable.

```bash
./program
```

Run a local executable.

```bash
bash script.sh
```

Run Bash.

```bash
python3 script.py
```

Run Python.

```bash
whoami
```

Who am I?

```bash
id
```

What permissions/groups do I have?

```bash
sudo -l
```

What am I allowed to run with sudo?

```bash
ps aux
```

What is running?

```bash
env
```

What environment variables exist?

```bash
history
```

What commands were previously executed?

---

# Golden Linux CTF Check

```bash
whoami
id
pwd
ls -la
```

Then:

```bash
find . -type f
```

Then:

```bash
grep -aRniE "flag|secret|password|token|key" . 2>/dev/null
```

Then:

```bash
find . -iname "*flag*" -o -iname "*secret*" -o -iname "*pass*"
```

Then check:

```bash
env
history
sudo -l
ps aux
```

And whenever you find an unknown file:

```bash
file <file>
strings <file>
stat <file>
```
