#!/bin/bash


echo -n "source="
read source

echo -n "ip="
read ip

echo -n "user="
read user	

echo -n "destination="
read destination

pingping=$(ping $ip -c2 | grep '64' | wc -l)

echo $pingping 
if [ $pingping -gt 0 ]; then
	scp $source $user@$ip:$destination
fi
if [ $pingping -eq 0 ]; then
	echo "Copie annulee!!!"
fi












