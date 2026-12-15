#!/bin/bash

echo -n "n="
read n


declare -A tab


for ((i=0; i<n; i++)) 
	do


		for ((j=0; j<n; j++)) 
			do
				if [ $i -ge $j ]; then

					if [ $i -eq $j ]; then


						tab["$i","$j"]=1	
						echo -n 1" "		
					elif [ $j -eq 0 ]; then
						tab["$i","$j"]=1
						echo -n 1" "	
					else
						val1=${tab["$[i-1]","$j"]}
						val2=${tab["$[i-1]","$[j-1]"]}

						tab["$i","$j"]=$[val1+val2]
						echo -n ${tab["$i","$j"]}" "
					fi		
					
			
				fi
		done
	echo "" 
done
