# Linux Forensics CTF Cheat Sheet

Focused on **disk images, partitions, deleted files, filesystem metadata, timelines, carving, and Sleuth Kit** for CTF forensics.

---

# 1. Identify the Evidence File

```bash
file <image>
```

Identify what the file actually is.

Example:

```bash
file challenge.dd
```

Possible outputs:

```text
DOS/MBR boot sector
Linux rev 1.0 ext4 filesystem
FAT filesystem
data
```

---

```bash
ls -lh <image>
```

Check file size.

Example:

```bash
ls -lh disk.img
```

---

```bash
sha256sum <image>
```

Calculate a SHA-256 hash.

Useful for confirming that the forensic image has not changed.

Example:

```bash
sha256sum challenge.dd
```

---

# 2. Common Disk Image Extensions

You may encounter:

```text
.dd
.img
.raw
.E01
.vhd
.vhdx
.iso
```

Typical CTF raw images:

```text
disk.dd
disk.img
partition.img
filesystem.img
```

---

# 3. fdisk — View Partitions

```bash
fdisk -l <image>
```

Display partition information.

Example:

```bash
fdisk -l disk.dd
```

Look for:

```text
Start
End
Sectors
Type
```

Example:

```text
Device      Start     End Sectors Type
disk.dd1     2048   53247   51200 Linux
disk.dd2    53248  118783   65536 W95 FAT32
```

The important part is usually the **Start sector**.

---

For more detailed partition information:

```bash
fdisk -x <image>
```

Example:

```bash
fdisk -x disk.dd
```

Useful for seeing:

* Sector size
* Partition type
* Start sector
* End sector
* CHS information

---

# 4. mmls — Sleuth Kit Partition Viewer

One of the most important CTF forensic commands.

```bash
mmls <image>
```

Example:

```bash
mmls disk.dd
```

Example output:

```text
DOS Partition Table
Offset Sector: 0
Units are in 512-byte sectors

Slot    Start        End          Length       Description
00:     0000000000   0000000000   0000000001   Primary Table
01:     0000000001   0000002047   0000002047   Unallocated
02:     0000002048   0000053247   0000051200   Linux
03:     0000053248   0000118783   0000065536   FAT32
```

If the partition starts at:

```text
2048
```

use that with Sleuth Kit commands:

```bash
fls -o 2048 disk.dd
```

`-o` means **filesystem offset in sectors**.

---

# 5. Always Know the Difference: Sector vs Byte Offset

Sleuth Kit commonly uses:

```text
sector offset
```

Linux `mount` often uses:

```text
byte offset
```

If:

```text
Start sector = 2048
Sector size = 512
```

Then:

```text
Byte offset = 2048 × 512
            = 1048576
```

You can calculate it directly in Bash:

```bash
echo $((2048*512))
```

Result:

```text
1048576
```

---

# 6. fsstat — Filesystem Information

```bash
fsstat -o <offset> <image>
```

Example:

```bash
fsstat -o 2048 disk.dd
```

Shows information such as:

* Filesystem type
* Block size
* Inode range
* Volume name
* Filesystem layout
* Metadata structures
* FAT / EXT / NTFS details

Useful when you do not know what filesystem you are dealing with.

---

# 7. fls — List Files Inside an Image

One of the most useful Sleuth Kit tools.

Basic:

```bash
fls <image>
```

If there is a partition offset:

```bash
fls -o <offset> <image>
```

Example:

```bash
fls -o 2048 disk.dd
```

This lists files and directories in the filesystem.

---

# 8. fls Recursive

```bash
fls -r -o <offset> <image>
```

Example:

```bash
fls -r -o 2048 disk.dd
```

Recursively lists files and directories.

Very useful in CTFs.

---

# 9. Search fls Results

Search for possible flags:

```bash
fls -r -o 2048 disk.dd | grep -i flag
```

Search for passwords:

```bash
fls -r -o 2048 disk.dd | grep -Ei "flag|pass|secret|key|token"
```

Search for interesting extensions:

```bash
fls -r -o 2048 disk.dd | grep -Ei "\.txt|\.zip|\.png|\.jpg|\.db|\.log"
```

---

# 10. Understanding fls Output

Example:

```text
r/r 128: flag.txt
d/d 130: Documents
r/r * 145: secret.txt
```

Meaning:

```text
r/r = regular file
d/d = directory
*   = deleted entry
128 = metadata/inode address
```

The number is extremely important because you can use it with:

```bash
icat
istat
```

---

# 11. fls — Deleted Files

Show deleted entries:

```bash
fls -d -o <offset> <image>
```

Example:

```bash
fls -d -o 2048 disk.dd
```

Recursive deleted files:

```bash
fls -r -d -o 2048 disk.dd
```

Search deleted files:

```bash
fls -r -d -o 2048 disk.dd | grep -Ei "flag|secret|pass"
```

Deleted files are extremely common in CTF forensics.

---

# 12. fls — Directory Only

```bash
fls -D -o <offset> <image>
```

List directories.

Recursive:

```bash
fls -r -D -o <offset> <image>
```

---

# 13. fls — Files Only

```bash
fls -F -o <offset> <image>
```

Show files only.

Recursive:

```bash
fls -r -F -o <offset> <image>
```

---

# 14. icat — Extract Files

Use the metadata/inode number obtained from `fls`.

Example:

```text
r/r 128: flag.txt
```

Extract:

```bash
icat -o 2048 disk.dd 128
```

This prints the file contents to the terminal.

---

Save it:

```bash
icat -o 2048 disk.dd 128 > flag.txt
```

---

Then inspect:

```bash
file flag.txt
cat flag.txt
```

---

# 15. Recover Deleted Files With icat

Suppose:

```bash
fls -r -d -o 2048 disk.dd
```

returns:

```text
r/r * 145: deleted_secret.txt
```

Recover:

```bash
icat -o 2048 disk.dd 145 > recovered_secret.txt
```

Then:

```bash
file recovered_secret.txt
strings recovered_secret.txt
```

---

# 16. istat — Inspect File Metadata

```bash
istat -o <offset> <image> <inode>
```

Example:

```bash
istat -o 2048 disk.dd 145
```

Useful information includes:

* File size
* Allocation status
* UID / GID
* File mode
* Access time
* Modification time
* Change time
* Creation/Birth time
* Data blocks

Useful when the challenge asks:

```text
When was the file deleted?
When was the file modified?
Who owned the file?
What inode was used?
```

---

# 17. MACB Timestamps

For forensic timelines:

```text
M = Modified
A = Accessed
C = Metadata Changed
B = Birth / Created
```

These are commonly called:

```text
MACB timestamps
```

Example questions:

```text
When was secret.txt created?
When was malware.sh modified?
Which file was accessed last?
```

Use:

```bash
istat
```

or a full timeline with:

```bash
mactime
```

---

# 18. Create a Timeline With fls

Create a body file:

```bash
fls -r -m / -o <offset> <image> > bodyfile.txt
```

Example:

```bash
fls -r -m / -o 2048 disk.dd > bodyfile.txt
```

The `-m /` option tells `fls` to generate output suitable for `mactime`.

---

# 19. mactime — Create Timeline

```bash
mactime -b bodyfile.txt
```

Save the result:

```bash
mactime -b bodyfile.txt > timeline.txt
```

Then:

```bash
less timeline.txt
```

Search:

```bash
grep -Ei "flag|secret|deleted|tmp" timeline.txt
```

---

# 20. Filter Timeline by Date

Example:

```bash
mactime -b bodyfile.txt 2026-01-01..2026-01-31
```

Show events in a date range.

This is useful when the challenge gives an incident date.

---

# 21. sorter — Automatically Organize Files

Sleuth Kit includes:

```bash
sorter
```

Example:

```bash
sorter -o 2048 -d sorted disk.dd
```

This attempts to classify files by type and place them into directories.

Can help when dealing with hundreds or thousands of files.

---

# 22. blkls — Extract Unallocated Space

Very useful for deleted data.

```bash
blkls -o <offset> <image> > unallocated.bin
```

Example:

```bash
blkls -o 2048 disk.dd > unallocated.bin
```

This extracts filesystem **unallocated space**.

Then inspect:

```bash
strings unallocated.bin | grep -Ei "flag|secret|password"
```

Or:

```bash
binwalk unallocated.bin
```

---

# 23. blkcat — Read a Filesystem Block

```bash
blkcat -o <offset> <image> <block>
```

Example:

```bash
blkcat -o 2048 disk.dd 1234
```

Used when `istat` tells you which block contains a file.

More advanced, but useful when direct recovery fails.

---

# 24. ifind — Find Metadata Address From Block

```bash
ifind -o <offset> <image> -d <block>
```

Example:

```bash
ifind -o 2048 disk.dd -d 1234
```

Helps answer:

```text
Which inode owns this data block?
```

---

# 25. ffind — Find Filename From Inode

```bash
ffind -o <offset> <image> <inode>
```

Example:

```bash
ffind -o 2048 disk.dd 145
```

Useful when you know the inode but not its filename.

---

# 26. ils — List Inodes

```bash
ils -o <offset> <image>
```

Shows inode metadata.

Useful for deeper deleted-file and filesystem analysis.

---

# 27. img_stat

```bash
img_stat <image>
```

Show basic forensic image information.

Example:

```bash
img_stat disk.dd
```

---

# 28. Mount a Partition Read-Only

First find the partition start:

```bash
mmls disk.dd
```

Suppose:

```text
Start sector = 2048
Sector size = 512
```

Calculate:

```bash
echo $((2048*512))
```

Then create a mount point:

```bash
sudo mkdir -p /mnt/ctf
```

Mount read-only:

```bash
sudo mount -o loop,ro,offset=$((2048*512)) disk.dd /mnt/ctf
```

Then:

```bash
ls -la /mnt/ctf
```

---

# 29. Why Use Read-Only?

Always prefer:

```text
ro
```

during forensic analysis.

It means:

```text
read-only
```

This reduces the chance of accidentally modifying the evidence.

---

# 30. Unmount

```bash
sudo umount /mnt/ctf
```

Do this when finished.

---

# 31. losetup — Create Loop Devices

Instead of manually calculating offsets:

```bash
sudo losetup -Pf --show disk.dd
```

Example output:

```text
/dev/loop0
```

Then check:

```bash
lsblk
```

You may see:

```text
loop0
├─loop0p1
└─loop0p2
```

Mount:

```bash
sudo mount -o ro /dev/loop0p1 /mnt/ctf
```

Detach:

```bash
sudo losetup -d /dev/loop0
```

---

# 32. Extract a Partition With dd

Suppose:

```text
Start = 2048
Length = 51200 sectors
Sector size = 512
```

Extract:

```bash
dd if=disk.dd of=partition.img bs=512 skip=2048 count=51200
```

Then:

```bash
file partition.img
```

You can now analyze it directly:

```bash
fls partition.img
```

---

# 33. Extract Partition Without Count

If you only know the starting sector:

```bash
dd if=disk.dd of=partition.img bs=512 skip=2048
```

This copies from that point until the end of the image.

It may include additional partitions, so use a proper `count` when possible.

---

# 34. Search Raw Image With strings

```bash
strings disk.dd
```

Search immediately for flags:

```bash
strings disk.dd | grep -Ei "flag|picoCTF|HTB|secret|password"
```

This is a quick check and sometimes directly solves beginner CTFs.

---

# 35. strings With Offsets

```bash
strings -t d disk.dd
```

Show decimal byte offsets.

Hexadecimal:

```bash
strings -t x disk.dd
```

Example:

```text
1f4a20 flag{hidden_here}
```

That offset can be useful for further raw inspection.

---

# 36. Hex View of Disk Image

```bash
xxd disk.dd | less
```

First 512 bytes:

```bash
xxd -l 512 disk.dd
```

Useful for checking:

```text
MBR
boot sectors
filesystem signatures
magic bytes
```

---

# 37. Inspect MBR

The Master Boot Record is normally the first:

```text
512 bytes
```

View:

```bash
xxd -l 512 disk.dd
```

The MBR signature often ends with:

```text
55 aa
```

---

# 38. File Carving With foremost

```bash
foremost -i disk.dd -o recovered/
```

Attempts to recover files using file signatures.

Useful for:

```text
JPG
PNG
PDF
ZIP
DOC
AVI
```

Inspect results:

```bash
find recovered/ -type f
```

---

# 39. File Carving With scalpel

If installed:

```bash
scalpel disk.dd -o recovered/
```

Similar purpose to `foremost`.

Useful when filesystem metadata is destroyed or deleted.

---

# 40. PhotoRec

```bash
photorec disk.dd
```

Interactive file-carving tool.

Very effective at recovering files based on signatures.

Useful when:

```text
filesystem metadata is corrupted
partition is damaged
files were deleted
```

---

# 41. TestDisk

```bash
testdisk disk.dd
```

Interactive tool for:

* Finding partitions
* Recovering lost partitions
* Browsing files
* Recovering deleted files

Useful when `mmls` or normal mounting does not reveal the expected filesystem.

---

# 42. Bulk Extractor

```bash
bulk_extractor disk.dd -o bulk_output
```

Extracts forensic artifacts without relying on the filesystem.

Can find things such as:

```text
URLs
email addresses
IP addresses
domains
encoded strings
```

Then:

```bash
find bulk_output -type f
```

Search:

```bash
grep -RniE "flag|secret|password" bulk_output/
```

---

# 43. Binwalk Against Disk Images

```bash
binwalk disk.dd
```

Look for embedded signatures.

Extract:

```bash
binwalk -e disk.dd
```

Can detect:

```text
archives
compressed data
images
filesystems
embedded binaries
```

Not a replacement for Sleuth Kit, but useful as a secondary scan.

---

# 44. Search Mounted Filesystem

After mounting:

```bash
find /mnt/ctf -type f
```

Search filenames:

```bash
find /mnt/ctf -type f | grep -Ei "flag|secret|pass|key|backup"
```

Search contents:

```bash
grep -aRniE "flag|password|secret|token|key" /mnt/ctf 2>/dev/null
```

---

# 45. Look for Hidden Files

Mounted filesystem:

```bash
find /mnt/ctf -name ".*"
```

Common interesting locations:

```text
/home/<user>/.bash_history
/home/<user>/.ssh/
/home/<user>/.config/
/root/
/tmp/
/var/tmp/
/var/log/
/etc/
```

---

# 46. Shell History in Disk Images

Search:

```bash
fls -r -o 2048 disk.dd | grep bash_history
```

Then obtain inode:

```text
r/r 250: .bash_history
```

Extract:

```bash
icat -o 2048 disk.dd 250 > bash_history.txt
```

Read:

```bash
cat bash_history.txt
```

CTF flags or useful commands are often hidden in shell history.

---

# 47. SSH Artifacts

Search:

```bash
fls -r -o 2048 disk.dd | grep -Ei "\.ssh|id_rsa|authorized_keys|known_hosts"
```

Interesting files:

```text
.ssh/id_rsa
.ssh/id_rsa.pub
.ssh/authorized_keys
.ssh/known_hosts
```

Extract with `icat`.

---

# 48. Logs

Search for logs:

```bash
fls -r -o 2048 disk.dd | grep -Ei "\.log$|/log/"
```

Common Linux log locations:

```text
/var/log/auth.log
/var/log/syslog
/var/log/messages
/var/log/apache2/
/var/log/nginx/
```

Extract and analyze them.

---

# 49. Authentication Logs

If mounted:

```bash
grep -Ei "failed|accepted|sudo|session" /mnt/ctf/var/log/auth.log
```

Can reveal:

* Failed logins
* Successful SSH logins
* sudo usage
* User sessions

---

# 50. Browser Artifacts

Search:

```bash
fls -r -o 2048 disk.dd | grep -Ei "chrome|firefox|history|cookies"
```

Common Firefox:

```text
places.sqlite
cookies.sqlite
logins.json
key4.db
```

Common Chromium/Chrome:

```text
History
Cookies
Login Data
```

SQLite databases can be inspected with:

```bash
sqlite3 <database>
```

---

# 51. SQLite Artifacts

Example:

```bash
sqlite3 History
```

Inside:

```sql
.tables
```

Then:

```sql
.schema
```

Example Chrome URL query:

```sql
SELECT url,title,last_visit_time FROM urls;
```

---

# 52. Search for Deleted Files by Name

```bash
fls -r -d -o 2048 disk.dd | grep -Ei "flag|secret|password|history|backup"
```

Very common CTF technique.

---

# 53. Search All Filesystems

If the image has several partitions:

```bash
mmls disk.dd
```

Example offsets:

```text
2048
53248
118784
```

Check each:

```bash
fls -r -o 2048 disk.dd
fls -r -o 53248 disk.dd
fls -r -o 118784 disk.dd
```

A flag may be hidden in a secondary partition.

---

# 54. FAT Filesystems

Example:

```bash
fsstat -o 53248 disk.dd
```

Then:

```bash
fls -r -o 53248 disk.dd
```

Deleted FAT files are common in beginner CTFs.

Recover:

```bash
icat -o 53248 disk.dd <inode>
```

---

# 55. EXT Filesystems

For ext2/ext3/ext4:

```bash
fsstat -o 2048 disk.dd
```

Then:

```bash
fls -r -o 2048 disk.dd
```

Use:

```bash
istat
icat
```

for inode-based analysis.

---

# 56. NTFS Filesystems

If the image contains NTFS:

```bash
fsstat -o <offset> disk.dd
```

Important NTFS artifacts can include:

```text
$MFT
$LogFile
$UsnJrnl
$Recycle.Bin
```

Sleuth Kit can still inspect NTFS using:

```bash
fls
icat
istat
```

---

# 57. Recycle Bin

Search:

```bash
fls -r -o <offset> disk.dd | grep -i recycle
```

Windows deleted files may be inside:

```text
$Recycle.Bin
```

---

# 58. Unallocated Space Search

Extract:

```bash
blkls -o 2048 disk.dd > unallocated.bin
```

Then:

```bash
strings unallocated.bin | grep -Ei "flag|secret|password"
```

Also:

```bash
foremost -i unallocated.bin -o carved/
```

This can recover files even when no directory entry exists.

---

# 59. Check Slack Space

Sometimes data remains in unused space at the end of filesystem blocks.

Sleuth Kit can include slack space with specialized extraction techniques, but for CTFs a practical approach is:

```bash
blkls -s -o <offset> disk.dd > slack.bin
```

Then:

```bash
strings slack.bin
```

Search:

```bash
strings slack.bin | grep -Ei "flag|secret"
```

---

# 60. Search File Names and Metadata Together

```bash
fls -r -p -o 2048 disk.dd
```

`-p` shows full paths.

This makes results much easier to understand.

Example:

```text
r/r 128: /home/user/Documents/flag.txt
```

---

# 61. Best fls Command for CTFs

A very useful default:

```bash
fls -r -p -o <offset> <image>
```

Example:

```bash
fls -r -p -o 2048 disk.dd
```

Then search:

```bash
fls -r -p -o 2048 disk.dd | grep -Ei "flag|secret|pass|backup|history"
```

---

# 62. Extract Many Files With tsk_recover

Instead of extracting files one by one with `icat`:

```bash
tsk_recover -o <offset> <image> <output_directory>
```

Example:

```bash
mkdir recovered
tsk_recover -o 2048 disk.dd recovered/
```

This recovers allocated files from the filesystem.

Then:

```bash
find recovered -type f
```

Search:

```bash
grep -aRniE "flag|secret|password" recovered/ 2>/dev/null
```

---

# 63. Recover Deleted Files With tsk_recover

```bash
tsk_recover -e -o <offset> <image> recovered/
```

`-e` attempts to recover all files including deleted/unallocated entries when possible.

Very useful for CTFs where you want a quick bulk extraction.

---

# 64. Extract Everything Then Grep

Common CTF shortcut:

```bash
mkdir recovered
tsk_recover -e -o 2048 disk.dd recovered/
```

Then:

```bash
grep -aRniE "flag|secret|password|token|key" recovered/ 2>/dev/null
```

Also search filenames:

```bash
find recovered -type f | grep -Ei "flag|secret|pass|backup"
```

---

# 65. Timeline Workflow

```bash
fls -r -m / -o 2048 disk.dd > bodyfile.txt
```

Then:

```bash
mactime -b bodyfile.txt > timeline.csv
```

Search:

```bash
grep -Ei "flag|secret|tmp|download|bash" timeline.csv
```

Useful for questions such as:

```text
What file was created first?
When was a file deleted?
What happened before the compromise?
Which file appeared at 14:32?
```

---

# 66. Fast Disk CTF Workflow

Start:

```bash
file disk.dd
```

Then:

```bash
mmls disk.dd
```

Find the partition offset.

Example:

```text
2048
```

Check filesystem:

```bash
fsstat -o 2048 disk.dd
```

List everything:

```bash
fls -r -p -o 2048 disk.dd
```

Search:

```bash
fls -r -p -o 2048 disk.dd | grep -Ei "flag|secret|password|history|backup"
```

Check deleted:

```bash
fls -r -d -p -o 2048 disk.dd
```

Recover:

```bash
icat -o 2048 disk.dd <inode> > recovered_file
```

Inspect metadata:

```bash
istat -o 2048 disk.dd <inode>
```

---

# 67. Deep CTF Workflow

```text
1. Identify image
2. Inspect partition table
3. Identify filesystem
4. List allocated files
5. List deleted files
6. Search filenames
7. Recover suspicious files
8. Inspect inode timestamps
9. Search unallocated space
10. Carve files
11. Build filesystem timeline
12. Mount read-only if needed
```

Commands:

```bash
file disk.dd
mmls disk.dd
fsstat -o <OFFSET> disk.dd
fls -r -p -o <OFFSET> disk.dd
fls -r -d -p -o <OFFSET> disk.dd
icat -o <OFFSET> disk.dd <INODE>
istat -o <OFFSET> disk.dd <INODE>
blkls -o <OFFSET> disk.dd > unallocated.bin
fls -r -m / -o <OFFSET> disk.dd > bodyfile.txt
mactime -b bodyfile.txt > timeline.txt
```

---

# Commands You Should Memorize

## Partition map

```bash
mmls disk.dd
```

## Filesystem details

```bash
fsstat -o <OFFSET> disk.dd
```

## List files

```bash
fls -r -p -o <OFFSET> disk.dd
```

## Find deleted files

```bash
fls -r -d -p -o <OFFSET> disk.dd
```

## Recover file

```bash
icat -o <OFFSET> disk.dd <INODE>
```

## Save recovered file

```bash
icat -o <OFFSET> disk.dd <INODE> > recovered.file
```

## File metadata

```bash
istat -o <OFFSET> disk.dd <INODE>
```

## Extract unallocated space

```bash
blkls -o <OFFSET> disk.dd > unallocated.bin
```

## Recover whole filesystem

```bash
tsk_recover -e -o <OFFSET> disk.dd recovered/
```

## Build timeline

```bash
fls -r -m / -o <OFFSET> disk.dd > bodyfile.txt
mactime -b bodyfile.txt > timeline.txt
```

## Mount partition read-only

```bash
sudo mount -o loop,ro,offset=$((<OFFSET>*512)) disk.dd /mnt/ctf
```

---

# Golden Sleuth Kit Combo

```bash
mmls disk.dd
```

Find:

```text
OFFSET
```

Then:

```bash
fsstat -o <OFFSET> disk.dd
```

Then:

```bash
fls -r -p -o <OFFSET> disk.dd
```

Then deleted entries:

```bash
fls -r -d -p -o <OFFSET> disk.dd
```

When you find:

```text
r/r * 128: /home/user/flag.txt
```

Recover it:

```bash
icat -o <OFFSET> disk.dd 128 > flag.txt
```

Inspect:

```bash
file flag.txt
cat flag.txt
```

Check timestamps:

```bash
istat -o <OFFSET> disk.dd 128
```

That combination covers a very large number of beginner-to-intermediate **disk forensic CTF challenges**.
